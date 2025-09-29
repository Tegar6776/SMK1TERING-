<?php

namespace Database\Seeders;

use App\Models\NewsCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewsCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Berita Sekolah',
            'Prestasi Siswa',
            'Kegiatan Ekstrakurikuler',
            'Pengumuman',
            'Event Sekolah',
            'Akademik'
        ];

        foreach ($categories as $category) {
            NewsCategory::create([
                'name' => $category,
                'slug' => Str::slug($category),
            ]);
        }
    }
}
