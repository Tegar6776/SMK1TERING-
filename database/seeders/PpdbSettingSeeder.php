<?php

namespace Database\Seeders;

use App\Models\PpdbSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PpdbSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PpdbSetting::factory()->count(1)->create();
    }
}
