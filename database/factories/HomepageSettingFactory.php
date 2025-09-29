<?php

namespace Database\Factories;

use App\Models\HomepageSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HomepageSetting>
 */
class HomepageSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'hero_background' => 'homepage/hero-bg.jpg',
            'hero_title' => 'Selamat Datang di SMA Negeri 1 Jakarta',
            'hero_subtitle' => 'Mewujudkan generasi cerdas, berkarakter, dan berprestasi untuk masa depan Indonesia yang gemilang.',
            'hero_cta_text' => 'Daftar Sekarang',
            'hero_cta_url' => '/ppdb',
            'about_section' => [
                'title' => 'Tentang Sekolah Kami',
                'description' => 'SMA Negeri 1 Jakarta adalah sekolah unggulan yang telah berdiri sejak tahun 1950. Kami berkomitmen memberikan pendidikan berkualitas tinggi dengan fasilitas modern dan tenaga pengajar yang profesional.',
                'image' => 'homepage/about-image.jpg',
                'features' => [
                    'Akreditasi A',
                    'Tenaga Pengajar Bersertifikat',
                    'Fasilitas Lengkap',
                    'Program Unggulan'
                ]
            ],
            'featured_programs' => [
                [
                    'title' => 'Program IPA',
                    'description' => 'Program unggulan untuk siswa yang tertarik di bidang sains dan teknologi.',
                    'icon' => 'science',
                    'image' => 'programs/ipa.jpg'
                ],
                [
                    'title' => 'Program IPS',
                    'description' => 'Program untuk siswa yang berminat di bidang sosial dan humaniora.',
                    'icon' => 'social',
                    'image' => 'programs/ips.jpg'
                ],
                [
                    'title' => 'Program Bahasa',
                    'description' => 'Program khusus untuk pengembangan kemampuan berbahasa.',
                    'icon' => 'language',
                    'image' => 'programs/bahasa.jpg'
                ]
            ],
            'testimonials_section' => [
                'title' => 'Testimoni Alumni',
                'testimonials' => [
                    [
                        'name' => 'Budi Santoso',
                        'graduation_year' => '2020',
                        'current_status' => 'Mahasiswa ITB',
                        'message' => 'SMA Negeri 1 Jakarta memberikan bekal yang sangat baik untuk melanjutkan ke perguruan tinggi.',
                        'photo' => 'testimonials/budi.jpg'
                    ],
                    [
                        'name' => 'Sari Dewi',
                        'graduation_year' => '2019',
                        'current_status' => 'Mahasiswa UI',
                        'message' => 'Guru-guru di sini sangat membantu dalam mengembangkan potensi siswa.',
                        'photo' => 'testimonials/sari.jpg'
                    ]
                ]
            ],
            'statistics_section' => [
                'title' => 'Prestasi Sekolah',
                'stats' => [
                    [
                        'label' => 'Siswa Aktif',
                        'value' => '1200',
                        'icon' => 'users'
                    ],
                    [
                        'label' => 'Guru Berpengalaman',
                        'value' => '85',
                        'icon' => 'teacher'
                    ],
                    [
                        'label' => 'Prestasi Nasional',
                        'value' => '45',
                        'icon' => 'trophy'
                    ],
                    [
                        'label' => 'Tahun Berdiri',
                        'value' => '1950',
                        'icon' => 'calendar'
                    ]
                ]
            ]
        ];
    }
}
