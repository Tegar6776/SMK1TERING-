<?php

namespace Database\Seeders;

use App\Models\HomepageSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HomepageSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HomepageSetting::factory()->count(1)->create();
    }
}
