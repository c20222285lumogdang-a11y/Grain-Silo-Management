<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiloBinSeeder extends Seeder
{
    public function run(): void
    {
        $siloBins = [
            [
                'silo_bin_number' => 'BIN-001',
                'location' => 'North Area',
            ],
            [
                'silo_bin_number' => 'BIN-002',
                'location' => 'South Area',
            ],
            [
                'silo_bin_number' => 'BIN-003',
                'location' => 'East Area',
            ],
            [
                'silo_bin_number' => 'BIN-004',
                'location' => 'West Area',
            ],
            [
                'silo_bin_number' => 'BIN-005',
                'location' => 'Central Area',
            ],
        ];

        foreach ($siloBins as $siloBin) {
            DB::table('silo_bins')->updateOrInsert(
                ['silo_bin_number' => $siloBin['silo_bin_number']],
                ['location' => $siloBin['location']]
            );
        }
    }
}

