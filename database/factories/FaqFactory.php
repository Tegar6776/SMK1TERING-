<?php

namespace Database\Factories;

use App\Models\FaqCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Faq>
 */
class FaqFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $questionsAndAnswers = [
            [
                'question' => 'Bagaimana cara mendaftar PPDB secara online?',
                'answer' => 'Untuk mendaftar PPDB online, kunjungi website resmi sekolah dan isi formulir pendaftaran dengan lengkap. Pastikan semua dokumen pendukung sudah disiapkan dalam format digital.',
            ],
            [
                'question' => 'Apa saja persyaratan masuk kelas 10?',
                'answer' => 'Persyaratan masuk kelas 10 antara lain: lulus SMP/sederajat, menyerahkan fotokopi rapor, fotokopi ijazah, serta pas foto terbaru ukuran 3x4 sebanyak 2 lembar.',
            ],
            [
                'question' => 'Apakah ada beasiswa untuk siswa berprestasi?',
                'answer' => 'Ya, sekolah menyediakan beberapa jenis beasiswa untuk siswa berprestasi di bidang akademik maupun non-akademik. Informasi lebih lanjut bisa didapat dari BK atau bagian kesiswaan.',
            ],
            [
                'question' => 'Kapan tahun ajaran baru dimulai?',
                'answer' => 'Tahun ajaran baru biasanya dimulai pada pertengahan bulan Juli. Jadwal resmi akan diumumkan melalui website dan media sosial sekolah.',
            ],
            [
                'question' => 'Bagaimana prosedur pengajuan pindah sekolah?',
                'answer' => 'Untuk pindah sekolah, orang tua/wali siswa harus mengajukan surat permohonan ke kepala sekolah, disertai dokumen pendukung seperti rapor dan surat pindah dari sekolah asal.',
            ],
        ];

        $selected = fake()->randomElement($questionsAndAnswers);

        return [
            'faq_category_id' => FaqCategory::factory(),
            'question' => $selected['question'],
            'answer' => $selected['answer'],
            'sort_order' => fake()->numberBetween(0, 10),
            'is_active' => fake()->boolean(80),
        ];
    }
}
