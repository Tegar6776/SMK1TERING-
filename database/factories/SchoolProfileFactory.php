<?php

namespace Database\Factories;

use App\Models\SchoolProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SchoolProfile>
 */
class SchoolProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'SMA Negeri 1 Jakarta',
            'npsn' => '20104001',
            'address' => fake('id_ID')->address(),
            'phone' => fake('id_ID')->phoneNumber(),
            'email' => 'info@sman1jakarta.sch.id',
            'website' => 'https://www.sman1jakarta.sch.id',
            'headmaster_name' => fake('id_ID')->name(),
            'headmaster_welcome' => 'Selamat datang di SMA Negeri 1 Jakarta. Sebagai kepala sekolah, saya mengundang seluruh siswa untuk bergabung dalam lingkungan pendidikan yang kondusif dan berkualitas. Kami berkomitmen untuk mencetak generasi yang cerdas, berkarakter, dan siap menghadapi tantangan masa depan. Mari bersama-sama membangun prestasi dan mengukir sejarah gemilang di sekolah tercinta ini.',
            'headmaster_image' => 'profiles/headmaster.jpg',
            'history' => 'SMA Negeri 1 Jakarta didirikan pada tahun 1950 sebagai salah satu sekolah menengah atas pertama di Jakarta. Berawal dari sebuah bangunan sederhana dengan 3 ruang kelas, sekolah ini terus berkembang menjadi institusi pendidikan terkemuka. Sepanjang sejarahnya, sekolah telah meluluskan ribuan alumni yang tersebar di berbagai profesi dan berkontribusi bagi bangsa dan negara.',
            'vision' => 'Menjadi sekolah unggulan yang menghasilkan lulusan beriman, bertakwa, cerdas, terampil, mandiri, dan berkarakter mulia serta mampu bersaing di era global.',
            'mission' => "1. Menyelenggarakan pendidikan yang berkualitas dengan mengintegrasikan nilai-nilai agama, sains, dan teknologi.\n2. Mengembangkan potensi siswa secara optimal melalui pembelajaran yang inovatif dan kreatif.\n3. Membentuk karakter siswa yang berakhlak mulia dan memiliki jiwa kepemimpinan.\n4. Memfasilitasi pengembangan bakat dan minat siswa melalui berbagai kegiatan ekstrakurikuler.\n5. Menjalin kerjasama dengan berbagai pihak untuk meningkatkan kualitas pendidikan.",
            'organization_image' => 'profiles/organization-chart.jpg',
            'accreditation' => 'A',
        ];
    }
}
