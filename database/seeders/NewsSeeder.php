<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'title' => 'Simposium Internasional Riset Iklim & Kebijakan Publik 2026',
                'category' => 'Simposium',
                'excerpt' => 'Lebih dari 180 peneliti dan mahasiswa pascasarjana mempresentasikan hasil riset lintas negara di Auditorium Utama.',
                'content' => 'Lebih dari 180 peneliti dan mahasiswa pascasarjana mempresentasikan hasil riset lintas negara di Auditorium Utama.',
                'image' => 'images/berita-simposium.jpg',
                'image_alt' => 'Suasana Simposium Internasional Pascasarjana di auditorium kampus',
                'published_at' => '2026-12-20',
            ],
            [
                'title' => 'Perluasan Akses Jurnal Ilmiah & Ruang Riset Digital',
                'category' => 'Akademik',
                'excerpt' => 'Mahasiswa S2 dan S3 kini dapat mengakses 14 basis data jurnal internasional langsung melalui portal perpustakaan terpadu.',
                'content' => 'Mahasiswa S2 dan S3 kini dapat mengakses 14 basis data jurnal internasional langsung melalui portal perpustakaan terpadu.',
                'image' => 'images/perpustakaan-riset.jpg',
                'image_alt' => 'Ruang Perpustakaan Riset Pascasarjana yang tenang dan terang',
                'published_at' => '2026-12-14',
            ],
        ];

        foreach ($items as $item) {
            News::updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
