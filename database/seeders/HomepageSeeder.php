<?php

namespace Database\Seeders;

use App\Models\HomepageSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HomepageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HomepageSetting::create([
            'hero_title' => 'Selamat Datang di Sekolah Harapan Bangsa',
            'hero_subtitle' => 'Membentuk Generasi Unggul, Berkarakter, dan Berwawasan Global.',
            'hero_background' => 'homepage/hero-placeholder.jpg',

            'about_section' => [
                'title' => 'Tentang Sekolah Kami',
                'description' => '<p>Sekolah Harapan Bangsa berkomitmen untuk menyediakan pendidikan berkualitas yang mengintegrasikan nilai-nilai karakter, keunggulan akademik, dan wawasan global. Kami percaya setiap anak memiliki potensi unik yang perlu dikembangkan secara maksimal.</p><p>Dengan dukungan fasilitas modern dan tenaga pendidik profesional, kami menciptakan lingkungan belajar yang inspiratif, aman, dan menyenangkan bagi seluruh siswa.</p>',
                'image' => 'homepage/about-placeholder.jpg',
            ],

            'statistics_section' => [
                'title' => 'Sekolah Dalam Angka',
                'description' => 'Dedikasi kami tercermin dalam pencapaian dan pertumbuhan komunitas sekolah kami selama bertahun-tahun.',
                'stats' => [
                    ['value' => '1000+', 'label' => 'Siswa Aktif'],
                    ['value' => '75+', 'label' => 'Guru Profesional'],
                    ['value' => '50+', 'label' => 'Ekstrakurikuler'],
                    ['value' => '20+', 'label' => 'Penghargaan'],
                ],
            ],

            'featured_programs' => [
                'title' => 'Program Unggulan',
                'description' => 'Kami menawarkan berbagai program unggulan yang dirancang untuk mengembangkan potensi siswa secara holistik.',
                'programs' => [
                    ['title' => 'Kurikulum Merdeka', 'description' => 'Mengadopsi kurikulum terbaru untuk pembelajaran yang relevan dan fleksibel.', 'icon' => 'academic-cap'],
                    ['title' => 'Pengembangan Karakter', 'description' => 'Program pembinaan akhlak dan budi pekerti secara terintegrasi.', 'icon' => 'user-group'],
                    ['title' => 'Digital & Teknologi', 'description' => 'Pembelajaran berbasis teknologi untuk mempersiapkan siswa menghadapi era digital.', 'icon' => 'computer-desktop'],
                    ['title' => 'Bahasa Asing', 'description' => 'Program intensif Bahasa Inggris dan Mandarin untuk komunikasi global.', 'icon' => 'language'],
                ],
            ],

            'testimonials_section' => [
                'title' => 'Apa Kata Mereka?',
                'description' => 'Kesan dan pengalaman dari para siswa, orang tua, dan alumni kami.',
                'testimonials' => [
                    ['name' => 'Andi Pratama', 'role' => 'Alumni 2020', 'quote' => 'Sekolah ini memberikan fondasi yang kuat untuk saya melanjutkan ke perguruan tinggi. Guru-gurunya sangat mendukung!', 'image' => 'testimonials/alumni-1.jpg'],
                    ['name' => 'Budi Santoso', 'role' => 'Orang Tua Siswa', 'quote' => 'Anak saya menjadi lebih percaya diri dan aktif sejak bersekolah di sini. Lingkungannya sangat positif.', 'image' => 'testimonials/parent-1.jpg'],
                    ['name' => 'Citra Lestari', 'role' => 'Siswa Kelas 12', 'quote' => 'Fasilitasnya lengkap dan banyak kegiatan ekstrakurikuler yang seru. Saya bangga menjadi bagian dari sekolah ini.', 'image' => 'testimonials/student-1.jpg'],
                ],
            ],
        ]);
    }
}
