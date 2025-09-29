<?php

namespace Database\Factories;

use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ContactMessage>
 */
class ContactMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $messages = [
            'Saya ingin menanyakan tentang prosedur pendaftaran siswa baru untuk tahun ajaran mendatang.',
            'Apakah sekolah menyediakan program beasiswa untuk siswa berprestasi?',
            'Bagaimana cara mendapatkan informasi lengkap tentang kurikulum yang diterapkan?',
            'Saya tertarik untuk mengetahui fasilitas yang tersedia di sekolah ini.',
            'Mohon informasi mengenai kegiatan ekstrakurikuler yang ada di sekolah.',
            'Kapan jadwal tes masuk untuk calon siswa baru?',
            'Apakah ada program pertukaran pelajar atau kerjasama dengan sekolah lain?',
        ];

        return [
            'name' => fake('id_ID')->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake('id_ID')->optional(0.8)->phoneNumber(),
            'message' => fake('id_ID')->randomElement($messages),
            'status' => fake()->randomElement(['new', 'read', 'replied', 'archived']),
            'ip_address' => fake()->optional(0.9)->ipv4(),
            'user_agent' => fake()->optional(0.9)->userAgent(),
            'replied_at' => fake()->optional(0.3)->dateTimeBetween('-6 months', 'now'),
        ];
    }
}
