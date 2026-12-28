<?php

namespace Database\Seeders;

use App\Models\Seminar;
use Illuminate\Database\Seeder;

class SeminarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seminars = [
            [
                'title' => 'Seminar Nasional Ketahanan Pangan Berkelanjutan',
                'description' => 'Pembahasan strategi adaptasi iklim dan inovasi teknologi pertanian bersama guru besar Ilmu Lingkungan.',
                'program_name' => 'Magister & Doktor Ilmu Lingkungan',
                'seminar_date' => '2027-01-15',
                'time_range' => '09.00 – 11.30 WIB',
                'location' => 'Auditorium Lt. 3 Gedung Pascasarjana',
                'short_location' => 'Auditorium Lt. 3',
                'status' => 'dibuka',
            ],
            [
                'title' => 'Kolokium Riset Kebijakan Energi Terbarukan',
                'description' => 'Pemaparan hasil penelitian mahasiswa Magister Teknik Sistem Energi mengenai transisi energi daerah.',
                'program_name' => 'Magister Teknik Sistem Energi',
                'seminar_date' => '2027-01-22',
                'time_range' => '13.30 – 15.30 WIB',
                'location' => 'Ruang Sidang Utama Lt. 2 & Daring',
                'short_location' => 'Ruang Sidang Lt. 2',
                'status' => 'umum',
            ],
            [
                'title' => 'Sidang Terbuka Promosi Doktor Ilmu Manajemen',
                'description' => 'Ujian terbuka disertasi bertopik transformasi tata kelola lembaga keuangan syariah di era digital.',
                'program_name' => 'Doktor Ilmu Manajemen',
                'seminar_date' => '2027-01-29',
                'time_range' => '10.00 – 12.00 WIB',
                'location' => 'Ruang Promosi Doktor Gedung B',
                'short_location' => 'Ruang Promosi Gd. B',
                'status' => 'terbatas',
            ],
            [
                'title' => 'Lokakarya Penulisan Artikel Jurnal Internasional Q1',
                'description' => 'Pendampingan teknis metodologi dan struktur publikasi ilmiah bagi mahasiswa S2 dan S3.',
                'program_name' => 'Lintas Program Studi S2 & S3',
                'seminar_date' => '2027-02-05',
                'time_range' => '09.00 – 14.00 WIB',
                'location' => 'Lab Riset Digital Lt. 4',
                'short_location' => 'Lab Riset Lt. 4',
                'status' => 'dibuka',
            ],
            [
                'title' => 'Simposium Internasional Riset Iklim & Kebijakan Publik',
                'description' => 'Forum tahunan diseminasi hasil riset kolaboratif lintas program studi pascasarjana.',
                'program_name' => 'Lintas Program Studi Pascasarjana',
                'seminar_date' => '2026-12-20',
                'time_range' => '08.30 – 16.00 WIB',
                'location' => 'Auditorium Utama Pascasarjana',
                'short_location' => 'Auditorium Utama',
                'status' => 'selesai',
            ],
        ];

        foreach ($seminars as $seminar) {
            Seminar::updateOrCreate(
                ['title' => $seminar['title']],
                $seminar
            );
        }
    }
}
