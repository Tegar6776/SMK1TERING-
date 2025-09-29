<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Disable foreign key checks
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $this->call([
            // Independent tables first (no foreign keys)
            UserSeeder::class,
            NewsCategorySeeder::class,
            FaqCategorySeeder::class,
            
            // Tables with foreign keys
            NewsSeeder::class,
            FaqSeeder::class,
            
            // Independent tables (no foreign keys)
            GallerySeeder::class,
            ContactMessageSeeder::class,
            
            // Singleton settings tables
            HomepageSettingSeeder::class,
            SchoolProfileSeeder::class,
            PpdbSettingSeeder::class,
        ]);

        // Re-enable foreign key checks
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
