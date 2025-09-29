<?php

namespace Database\Factories;

use App\Models\PpdbSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PpdbSetting>
 */
class PpdbSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ppdb_title' => 'Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2025/2026',
            'status' => fake()->randomElement(['coming_soon', 'open', 'closed']),
            'start_date' => fake()->dateTimeBetween('now', '+2 months'),
            'end_date' => fake()->dateTimeBetween('+2 months', '+4 months'),
            'registration_link' => 'https://ppdb.sman1jakarta.sch.id',
            'brochure_path' => 'ppdb/brosur-ppdb-2025.pdf',
            'contact_person' => [
                [
                    'name' => fake('id_ID')->name(),
                    'position' => 'Koordinator PPDB',
                    'phone' => fake('id_ID')->phoneNumber(),
                    'email' => fake()->safeEmail(),
                ],
                [
                    'name' => fake('id_ID')->name(),
                    'position' => 'Staff Administrasi',
                    'phone' => fake('id_ID')->phoneNumber(),
                    'email' => fake()->safeEmail(),
                ]
            ]
        ];
    }
}
