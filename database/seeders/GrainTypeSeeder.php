<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GrainTypeSeeder extends Seeder
{
    public function run(): void
    {
        $grainTypes = [
            [
                'grain_type' => 'Rice',
                'storage_fee_per_ton' => 1500.00,
            ],
            [
                'grain_type' => 'Corn',
                'storage_fee_per_ton' => 1200.00,
            ],
            [
                'grain_type' => 'Wheat',
                'storage_fee_per_ton' => 1800.00,
            ],
            [
                'grain_type' => 'Barley',
                'storage_fee_per_ton' => 1400.00,
            ],
            [
                'grain_type' => 'Soybean',
                'storage_fee_per_ton' => 1600.00,
            ],
        ];

        foreach ($grainTypes as $grainType) {
            DB::table('grain_types')->updateOrInsert(
                ['grain_type' => $grainType['grain_type']],
                ['storage_fee_per_ton' => $grainType['storage_fee_per_ton']]
            );
        }
    }
}
