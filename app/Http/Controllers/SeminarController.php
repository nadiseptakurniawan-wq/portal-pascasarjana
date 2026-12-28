<?php

namespace App\Http\Controllers;

use App\Models\Seminar;
use Illuminate\View\View;

class SeminarController extends Controller
{
    public function index(): View
    {
        $seminars = Seminar::query()
            ->orderBy('seminar_date', 'asc')
            ->get()
            ->map(fn (Seminar $seminar): array => [
                'title' => $seminar->title,
                'description' => $seminar->description,
                'program' => $seminar->program_name,
                'date' => $seminar->seminar_date->locale('id')->translatedFormat('d F Y'),
                'time' => $seminar->time_range,
                'location' => $seminar->location,
                'status' => $seminar->status,
                'status_label' => $seminar->status_label,
                'badge_variant' => $seminar->badge_variant,
            ])
            ->all();

        $filters = [
            ['key' => 'all', 'label' => 'Semua Seminar', 'short_label' => 'Semua'],
            ['key' => 'dibuka', 'label' => 'Pendaftaran Dibuka', 'short_label' => 'Dibuka'],
            ['key' => 'umum', 'label' => 'Terbuka untuk Umum', 'short_label' => 'Umum'],
            ['key' => 'terbatas', 'label' => 'Kuota Terbatas', 'short_label' => 'Terbatas'],
            ['key' => 'selesai', 'label' => 'Selesai', 'short_label' => 'Selesai'],
        ];

        return view('pages.seminars', [
            'seminars' => $seminars,
            'filters' => $filters,
        ]);
    }
}
