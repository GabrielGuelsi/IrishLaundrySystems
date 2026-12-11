<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Electrolux Professional Generation 7000 — The Compact Power.
 * Five products for /equipment/compact-washers-dryers. Specs are only the facts stated in the
 * approved 04 Dec 2026 design-review PDP blocks (manufacturer data sheets / range overview).
 * Idempotent: updateOrInsert keyed on slug, so re-running refreshes the rows.
 */
return new class extends Migration
{
    private const SLUGS = ['wp7-6', 'wp7-7', 'wp7-8', 'td7-7', 'td7-8'];

    public function up(): void
    {
        $now = now();
        $img = 'images/pages/compact-washers-dryers/';
        $range = 'Electrolux Professional Generation 7000 — The Compact Power';

        $washerControls = [
            'Control'           => 'UniVibe',
            'Heating options'   => 'Electric / non-heated',
            'Automatic Savings' => 'Standard',
            'Intelligent Dosing'=> 'Optional, with compatible system',
            'Power Balance'     => 'Standard',
            'Ergonomic design'  => '5-star ErgoCert',
        ];

        $products = [
            [
                'name'     => 'WP7-6 — Compact 6 kg Washer',
                'slug'     => 'wp7-6',
                'capacity' => '6 kg',
                'summary'  => 'A compact 6 kg washer for frequent smaller loads.',
                'image'    => $img.'WP7-washer.webp',
                'specs'    => [
                    'Main specification' => [
                        'Range'            => $range,
                        'Type'             => 'Compact washer',
                        'Nominal dry load' => '6 kg',
                        'Drum volume'      => '55 L',
                        'G-factor'         => '600',
                    ],
                    'Dimensions' => [
                        'Dimensions (W × D × H)' => '597 × 695 × 849.3 mm',
                    ],
                    'Controls & features' => $washerControls,
                ],
            ],
            [
                'name'     => 'WP7-7 — Compact 7 kg Washer',
                'slug'     => 'wp7-7',
                'capacity' => '7 kg',
                'summary'  => 'A 7 kg washer for regular professional washing in a compact room.',
                'image'    => $img.'WP7-washer.webp',
                'specs'    => [
                    'Main specification' => [
                        'Range'            => $range,
                        'Type'             => 'Compact washer',
                        'Nominal dry load' => '7 kg',
                        'Drum volume'      => '65 L',
                        'G-factor'         => '600',
                        'Extraction speed' => '1,495 rpm',
                        'Drum diameter'    => '480 mm',
                    ],
                    'Dimensions' => [
                        'Dimensions (W × D × H)' => '597 × 769.3 × 849.3 mm',
                    ],
                    'Controls & features' => $washerControls,
                ],
            ],
            [
                'name'     => 'WP7-8 — Compact 8 kg Washer',
                'slug'     => 'wp7-8',
                'capacity' => '8 kg',
                'summary'  => 'The largest washer capacity in the Compact Power range.',
                'image'    => $img.'WP7-washer.webp',
                'specs'    => [
                    'Main specification' => [
                        'Range'            => $range,
                        'Type'             => 'Compact washer',
                        'Nominal dry load' => '8 kg',
                        'Drum volume'      => '75 L',
                        'G-factor'         => '600',
                        'Extraction speed' => '1,495 rpm',
                        'Drum diameter'    => '480 mm',
                    ],
                    'Dimensions' => [
                        'Dimensions (W × D × H)' => '597 × 769.3 × 849.3 mm',
                    ],
                    'Controls & features' => $washerControls,
                ],
            ],
            [
                'name'     => 'TD7-7 — Compact 7 kg Dryer',
                'slug'     => 'td7-7',
                'capacity' => '7 kg class',
                'summary'  => 'A compact 7 kg dryer available in vented or condensing formats.',
                'image'    => $img.'TD7-7.webp',
                'specs'    => [
                    'Main specification' => [
                        'Range'                        => $range,
                        'Type'                         => 'Compact tumble dryer',
                        'Marketing model class'        => '7 kg',
                        'Rated load by filling factor' => '8 kg (1:16); 6 kg (1:22)',
                        'Drum volume'                  => '130 L',
                        'Dryer configurations'         => 'Electric; vented or condensing',
                    ],
                    'Dimensions' => [
                        'Dimensions (W × D × H)' => '597 × 693.8 × 830 mm',
                    ],
                    'Controls & features' => [
                        'Control'           => 'UniVibe',
                        'Reversing drum'    => 'Standard',
                        'Ergonomic design'  => '5-star ErgoCert',
                        'Moisture control'  => 'Residual Moisture Control (RMC) standard',
                        'Horizontal filter' => 'Not listed for this model',
                    ],
                ],
            ],
            [
                'name'     => 'TD7-8 — Compact 8 kg Dryer',
                'slug'     => 'td7-8',
                'capacity' => '8 kg class',
                'summary'  => 'An 8 kg class dryer with vented and heat pump options.',
                'image'    => $img.'TD7-8.webp',
                'specs'    => [
                    'Main specification' => [
                        'Range'                        => $range,
                        'Type'                         => 'Compact tumble dryer',
                        'Marketing model class'        => '8 kg',
                        'Rated load by filling factor' => '9 kg (1:15); 7.5 kg (1:18); 6.1 kg (1:22)',
                        'Drum volume'                  => '135 L',
                        'Dryer configurations'         => 'Electric or gas vented / heat pump',
                    ],
                    'Dimensions' => [
                        'Dimensions (W × D × H)' => '597 × 809.4 × 1033 mm',
                    ],
                    'Controls & features' => [
                        'Control'           => 'UniVibe',
                        'Reversing drum'    => 'Standard',
                        'Ergonomic design'  => '5-star ErgoCert',
                        'Moisture control'  => 'Moisture Balance optional',
                        'Horizontal filter' => 'Standard',
                    ],
                ],
            ],
        ];

        foreach ($products as $i => $p) {
            $exists = DB::table('equipment')->where('slug', $p['slug'])->exists();

            DB::table('equipment')->updateOrInsert(
                ['slug' => $p['slug']],
                array_merge([
                    'name'       => $p['name'],
                    'category'   => 'compact-washers-dryers',
                    'capacity'   => $p['capacity'],
                    'summary'    => $p['summary'],
                    'sectors'    => json_encode([]),
                    'specs'      => json_encode($p['specs'], JSON_UNESCAPED_UNICODE),
                    'image_path' => $p['image'],
                    'is_active'  => true,
                    'sort_order' => $i + 1,
                    'updated_at' => $now,
                ], $exists ? [] : ['created_at' => $now])
            );
        }
    }

    public function down(): void
    {
        DB::table('equipment')->whereIn('slug', self::SLUGS)->delete();
    }
};
