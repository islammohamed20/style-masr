<?php

namespace Database\Seeders;

use App\Models\SheinSyncSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SheinSyncSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SheinSyncSetting::firstOrCreate(
            ['id' => 1],
            [
                'base_currency' => 'USD',
                'usd_to_egp_rate' => 50.00,
                'eur_to_egp_rate' => 55.00,
                'gbp_to_egp_rate' => 63.00,
                'markup_percentage' => 20.00,
                'auto_sync' => false,
                'sync_interval_hours' => 24,
            ]
        );
    }
}
