<?php

namespace Database\Factories;

use App\Models\NewsCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\News>
 */
class NewsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $headlines = [
            'Pemerintah Resmi Luncurkan Program Digitalisasi Sekolah',
            'Siswa SMA Negeri 1 Juara Olimpiade Sains Nasional',
            'PPDB Online 2025 Resmi Dibuka, Ini Jadwal Lengkapnya',
            'Kegiatan Pramuka Diperkuat untuk Pembentukan Karakter',
            'SMK Negeri Siapkan Siswa Menghadapi Industri 4.0',
        ];
    
        $title = $this->faker->randomElement($headlines);
    
        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->randomNumber(4),
            'news_category_id' => NewsCategory::factory(),
            'user_id' => User::factory(),
            'featured_image' => 'news/' . fake()->slug(2) . '.jpg',
            'content' => fake('id_ID')->paragraphs(5, true),
            'excerpt' => fake('id_ID')->text(200),
            'status' => fake()->randomElement(['draft', 'published', 'archived']),
            'published_at' => fake()->optional(0.8)->dateTimeBetween('-1 year', 'now'),
            'meta_title' => fake()->optional(0.6)->sentence(6),
            'meta_description' => fake()->optional(0.6)->text(160),
        ];
    }
}
