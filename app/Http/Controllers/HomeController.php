<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\News;
use App\Models\Program;
use App\Models\Seminar;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $programSummaries = Program::orderBy('id')
            ->limit(2)
            ->get()
            ->map(fn (Program $program): array => [
                'label' => $program->slug === 'magister' ? "Magister ({$program->degree})" : "Doktor ({$program->degree})",
                'title' => $program->short_title,
                'meta' => "{$program->duration} • {$program->program_count}",
                'summary' => $program->summary,
                'cta' => "Pelajari Program {$program->degree}",
                'anchor' => $program->slug,
                'accent_border' => $program->degree === 'S3' ? 'border-t-gold-accent' : 'border-t-light-primary',
            ])
            ->all();

        $upcomingSeminars = Seminar::query()
            ->where('status', '!=', 'selesai')
            ->orderBy('seminar_date', 'asc')
            ->limit(3)
            ->get()
            ->map(fn (Seminar $seminar): array => [
                'title' => $seminar->title,
                'short_date' => $seminar->seminar_date->locale('id')->translatedFormat('d M Y'),
                'time' => $seminar->time_range,
                'short_location' => $seminar->short_location ?: $seminar->location,
                'status_label' => $seminar->status_label,
                'badge_variant' => $seminar->badge_variant,
            ])
            ->all();

        $newsItems = News::query()
            ->orderBy('published_at', 'desc')
            ->limit(2)
            ->get()
            ->map(fn (News $item): array => [
                'image' => $item->image,
                'image_url' => $item->image_url,
                'image_alt' => $item->image_alt ?: $item->title,
                'category' => $item->category,
                'date' => $item->published_at->locale('id')->translatedFormat('d F Y'),
                'title' => $item->title,
                'excerpt' => $item->excerpt,
            ])
            ->all();

        $announcements = Announcement::query()
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get()
            ->map(fn (Announcement $item): array => [
                'date' => $item->published_at->locale('id')->translatedFormat('d M Y'),
                'title' => $item->title,
                'excerpt' => $item->content,
            ])
            ->all();

        $studyProgramGroups = [
            [
                'cluster' => 'Rumpun Sains & Lingkungan',
                'title' => 'Ilmu Lingkungan & Sumber Daya',
                'programs' => [
                    'Magister Ilmu Lingkungan (S2)',
                    'Magister Pengelolaan Sumber Daya Alam (S2)',
                    'Doktor Ilmu Lingkungan (S3)',
                ],
            ],
            [
                'cluster' => 'Rumpun Kebijakan & Sosial',
                'title' => 'Kebijakan Publik & Manajemen',
                'programs' => [
                    'Magister Administrasi & Kebijakan Publik (S2)',
                    'Magister Manajemen Strategis (S2)',
                    'Doktor Ilmu Manajemen (S3)',
                ],
            ],
            [
                'cluster' => 'Rumpun Teknologi & Rekayasa',
                'title' => 'Teknologi Informasi & Sistem',
                'programs' => [
                    'Magister Teknologi Informasi (S2)',
                    'Magister Teknik Sistem Energi (S2)',
                    'Doktor Ilmu Komputer & Sistem (S3)',
                ],
            ],
        ];

        $facilities = [
            [
                'icon' => 'menu_book',
                'title' => 'Perpustakaan Riset',
                'description' => 'Koleksi tesis, disertasi, dan ruang baca tenang berkapasitas 120 kursi.',
            ],
            [
                'icon' => 'biotech',
                'title' => 'Laboratorium Terpadu',
                'description' => 'Fasilitas uji analisis dan komputasi untuk riset mahasiswa S2 dan S3.',
            ],
            [
                'icon' => 'co_present',
                'title' => 'Auditorium & Ruang Seminar',
                'description' => 'Ruang seminar modern berkapasitas 250 peserta dengan sistem konferensi hibrida.',
            ],
            [
                'icon' => 'groups',
                'title' => 'Ruang Diskusi Kolaboratif',
                'description' => 'Area bimbingan akademik dan diskusi kelompok riset antarprogram studi.',
            ],
        ];

        return view('pages.home', [
            'programSummaries' => $programSummaries,
            'upcomingSeminars' => $upcomingSeminars,
            'newsItems' => $newsItems,
            'announcements' => $announcements,
            'studyProgramGroups' => $studyProgramGroups,
            'facilities' => $facilities,
        ]);
    }
}
