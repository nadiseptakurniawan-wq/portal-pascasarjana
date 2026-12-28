<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $programs = [
            [
                'slug' => 'magister',
                'degree' => 'S2',
                'level_label' => 'Jenjang Strata Dua',
                'title' => 'Program Magister (S2)',
                'short_title' => 'Program Magister',
                'accreditation' => 'Akreditasi Unggul',
                'duration' => '4 Semester',
                'program_count' => '12 Program Studi',
                'summary' => 'Pendalaman keilmuan terapan dan riset strategis untuk pengembangan karier profesional maupun akademik.',
                'description' => 'Program Magister dirancang untuk memperdalam penguasaan teori dan metodologi riset terapan selama 4 semester (36–42 SKS), mempersiapkan lulusan sebagai peneliti, akademisi, maupun pemimpin profesional.',
                'requirements' => [
                    'Ijazah dan transkrip nilai Sarjana (S1) dari program studi terakreditasi (IPK min. 3,00).',
                    'Sertifikat kemampuan bahasa Inggris (TOEFL ITP/setara min. 475) & Tes Potensi Akademik.',
                    'Surat rekomendasi akademik dari dua dosen atau pimpinan instansi terkait.',
                ],
            ],
            [
                'slug' => 'doktor',
                'degree' => 'S3',
                'level_label' => 'Jenjang Strata Tiga',
                'title' => 'Program Doktor (S3)',
                'short_title' => 'Program Doktor',
                'accreditation' => 'Akreditasi Unggul',
                'duration' => '6 Semester',
                'program_count' => '6 Program Studi',
                'summary' => 'Riset orisinal tingkat lanjut dan publikasi bereputasi internasional di bawah bimbingan guru besar.',
                'description' => 'Program Doktor berfokus pada pengembangan kebaruan keilmuan melalui penelitian disertasi mandiri selama 6 semester, dengan luaran publikasi pada jurnal ilmiah internasional bereputasi.',
                'requirements' => [
                    'Ijazah dan transkrip nilai Magister (S2) sebidang atau serumpun (IPK min. 3,25).',
                    'Proposal rencana penelitian disertasi yang selaras dengan peta jalan riset promotor.',
                    'Sertifikat kemampuan bahasa Inggris (TOEFL ITP/IELTS setara min. 500) & TPA.',
                ],
            ],
        ];

        foreach ($programs as $program) {
            Program::updateOrCreate(
                ['slug' => $program['slug']],
                $program
            );
        }
    }
}
