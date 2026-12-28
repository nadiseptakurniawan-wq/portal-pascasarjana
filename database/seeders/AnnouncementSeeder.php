<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $announcements = [
            [
                'title' => 'Pembukaan Pendaftaran Mahasiswa Baru Gelombang I TA 2027/2028',
                'content' => 'Pendaftaran program Magister dan Doktor dibuka mulai 4 Januari hingga 28 Februari 2027.',
                'published_at' => '2026-12-24',
            ],
            [
                'title' => 'Jadwal Pengisian KRS Semester Genap 2026/2027',
                'content' => 'Mahasiswa aktif diharapkan berkonsultasi dengan pembimbing akademik sebelum 12 Januari 2027.',
                'published_at' => '2026-12-18',
            ],
            [
                'title' => 'Batas Akhir Unggah Draft Disertasi & Tesis Wisuda Periode II',
                'content' => 'Penyerahan berkas yudisium dilakukan melalui sekretariat program studi masing-masing.',
                'published_at' => '2026-12-10',
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::updateOrCreate(
                ['title' => $announcement['title']],
                $announcement
            );
        }
    }
}
