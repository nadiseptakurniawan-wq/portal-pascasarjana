<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        $programs = Program::query()
            ->orderBy('id')
            ->get()
            ->map(fn (Program $program): array => [
                'id' => $program->slug,
                'level_label' => $program->level_label,
                'accreditation' => $program->accreditation,
                'title' => $program->title,
                'description' => $program->description,
                'requirements_title' => $program->slug === 'magister'
                    ? 'Persyaratan Utama Magister (S2)'
                    : 'Persyaratan Utama Doktor (S3)',
                'requirements' => is_array($program->requirements) ? $program->requirements : [],
                'program_count' => $program->program_count,
                'accent_border' => $program->degree === 'S3' ? 'border-t-gold-accent' : 'border-t-light-primary',
            ])
            ->all();

        $admissionSteps = [
            [
                'step' => 'Tahap 1',
                'title' => 'Registrasi & Unggah Berkas',
                'description' => 'Calon mahasiswa melengkapi formulir daring dan mengunggah ijazah, transkrip, sertifikat TPA/TOEFL, serta proposal riset (khusus S3).',
            ],
            [
                'step' => 'Tahap 2',
                'title' => 'Verifikasi Administrasi',
                'description' => 'Tim sekretariat akademik memeriksa kelengkapan dan keabsahan seluruh dokumen persyaratan sesuai ketentuan program studi.',
            ],
            [
                'step' => 'Tahap 3',
                'title' => 'Wawancara Akademik',
                'description' => 'Uji substansi keilmuan dan kesiapan riset bersama tim penguji serta calon pembimbing atau promotor program studi.',
            ],
            [
                'step' => 'Tahap 4',
                'title' => 'Pengumuman & Registrasi Ulang',
                'description' => 'Hasil seleksi diumumkan secara resmi melalui portal dan peserta yang lolos melakukan registrasi ulang sesuai jadwal.',
            ],
        ];

        return view('pages.programs', [
            'programs' => $programs,
            'admissionSteps' => $admissionSteps,
        ]);
    }
}
