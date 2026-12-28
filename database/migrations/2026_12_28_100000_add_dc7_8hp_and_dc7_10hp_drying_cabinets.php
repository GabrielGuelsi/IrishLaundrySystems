<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * DC7-8HP and DC7-10HP: their cards on /equipment/drying-cabinets had no product page.
 * Idempotent (updateOrInsert by slug). Figures come from the Electrolux Professional data
 * sheets 438900499A and 438900489A (Nov 2026); width, depth and hanging length are also in
 * installation manuals 438941220 and 438941210. The summary is the one the other heat pump
 * cabinets already use.
 */
return new class extends Migration
{
    private function models(): array
    {
        return [
            'dc7-8hp' => $this->cabinet('DC7-8HP', 28, '6–8 kg', '18.5 m', '60 min', '0.23 kWh/kg', '6 kg', '1195 mm', '691 mm', '200 kg'),
            'dc7-10hp' => $this->cabinet('DC7-10HP', 29, '10 kg', '21 m', '71 min', '0.25 kWh/kg', '6.5 kg', '1395 mm', '692 mm', '211 kg'),
        ];
    }

    private function cabinet(string $model, int $sort, string $capacity, string $hanging, string $time, string $energy, string $testLoad, string $width, string $depth, string $weight): array
    {
        return [
            'name' => "$model — Heat Pump Drying Cabinet",
            'capacity' => 'Heat Pump',
            'summary' => 'Energy-saving heat pump drying cabinets that cut drying energy while protecting fabrics.',
            'specs' => [
                'Main specification' => [
                    'Type' => 'Heat pump drying cabinet',
                    'Model' => $model,
                    'Capacity, dry load' => $capacity,
                    'Hanging length' => $hanging,
                    'Drying time*' => $time,
                    'Energy per load*' => $energy,
                    'Maximum temperature' => '55°C',
                    'Noise level' => '48 dB(A)',
                    'Refrigerant' => 'R290',
                    '* Test conditions' => "$testLoad cotton load, 50% initial moisture dried to 0%",
                ],
                'Electrical connection' => [
                    'Voltage' => '230V 1~, 50 Hz',
                    'Total power' => '1.85 kW',
                    'Recommended fuse' => '10 A',
                ],
                'Dimensions' => [
                    'Width' => $width,
                    'Depth' => $depth,
                    'Height' => '1930 mm',
                    'Net weight' => $weight,
                    'Installation' => 'Floor-standing, no exhaust',
                ],
            ],
            // Electrolux publishes the same front photo for both models.
            'image_path' => 'images/pages/drying-cabinets/heatpump-dc7-10hp.jpg',
            'sort_order' => $sort,
        ];
    }

    public function up(): void
    {
        $now = now();

        foreach ($this->models() as $slug => $m) {
            $exists = DB::table('equipment')->where('slug', $slug)->exists();

            DB::table('equipment')->updateOrInsert(['slug' => $slug], array_merge($m, [
                'category' => 'drying-cabinets',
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
