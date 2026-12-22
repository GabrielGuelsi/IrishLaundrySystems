<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * New myPRO models for the Semi-Professional Product Finder (Dec 2026 brief):
 * myPRO XL WE1100P, TE1220E, TE1220G and myPRO Go WE2-9PS, TD2-8PS.
 * Idempotent (updateOrInsert by slug). Specs carry only the facts given in the
 * approved preview product blocks; full data sheets come from the range brochure.
 */
return new class extends Migration
{
    private function models(): array
    {
        return [
            'we1100p' => [
                'name' => 'myPRO XL Washer WE1100P',
                'capacity' => '12 kg',
                'summary' => '12 kg washer for bulkier business laundry loads.',
                'specs' => ['Main specification' => ['Range' => 'myPRO XL', 'Model' => 'WE1100P', 'Type' => 'Washer', 'Capacity' => '12 kg', 'Drain' => 'Drain pump']],
                'image_path' => 'images/pages/semi-professional/WE1100P.jpg',
                'sort_order' => 150,
            ],
            'te1220e' => [
                'name' => 'myPRO XL Electric Vented Dryer TE1220E',
                'capacity' => '12 kg',
                'summary' => '12 kg electric vented dryer for larger daily loads.',
                'specs' => ['Main specification' => ['Range' => 'myPRO XL', 'Model' => 'TE1220E', 'Type' => 'Electric vented dryer', 'Capacity' => '12 kg']],
                'image_path' => 'images/pages/semi-professional/TE1220.jpg',
                'sort_order' => 160,
            ],
            'te1220g' => [
                'name' => 'myPRO XL Gas Vented Dryer TE1220G',
                'capacity' => '12 kg',
                'summary' => '12 kg gas vented dryer for suitable installations.',
                'specs' => ['Main specification' => ['Range' => 'myPRO XL', 'Model' => 'TE1220G', 'Type' => 'Gas vented dryer', 'Capacity' => '12 kg']],
                'image_path' => 'images/pages/semi-professional/TE1220.jpg',
                'sort_order' => 170,
            ],
            'we2-9ps' => [
                'name' => 'myPRO Go Washer WE2-9PS',
                'capacity' => '9 kg',
                'summary' => '9 kg washer for guest-operated and shared laundry.',
                'specs' => ['Main specification' => ['Range' => 'myPRO Go', 'Model' => 'WE2-9PS', 'Type' => 'Washer', 'Capacity' => '9 kg', 'Operation' => 'Guest-operated, payment-ready']],
                // TODO: ILS official WE2-9PS photo — WE2-9 photo used meanwhile.
                'image_path' => 'images/pages/semi-professional/myPRO Edge - Washers we2-9.jpg',
                'sort_order' => 180,
            ],
            'td2-8ps' => [
                'name' => 'myPRO Go Condenser Dryer TD2-8PS',
                'capacity' => '8 kg',
                'summary' => '8 kg condenser dryer for guest-operated laundry.',
                'specs' => ['Main specification' => ['Range' => 'myPRO Go', 'Model' => 'TD2-8PS', 'Type' => 'Condenser dryer', 'Capacity' => '8 kg', 'Operation' => 'Payment-ready']],
                // TODO: ILS official TD2-8PS photo — TD2-8 photo used meanwhile.
                'image_path' => 'images/pages/semi-professional/Condense dryertd2-8.jpg',
                'sort_order' => 190,
            ],
        ];
    }

    public function up(): void
    {
        $now = now();

        foreach ($this->models() as $slug => $m) {
            $exists = DB::table('equipment')->where('slug', $slug)->exists();

            DB::table('equipment')->updateOrInsert(['slug' => $slug], array_merge($m, [
                'category' => 'semi-professional',
                'sectors' => json_encode([]),
                'specs' => json_encode($m['specs']),
                'is_active' => true,
                'updated_at' => $now,
            ], $exists ? [] : ['created_at' => $now]));
        }
    }

    public function down(): void
    {
        DB::table('equipment')->whereIn('slug', array_keys($this->models()))->delete();
    }
};
