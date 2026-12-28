<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\News;
use App\Models\Program;
use App\Models\Seminar;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'seminars' => Seminar::count(),
                'programs' => Program::count(),
                'news' => News::count(),
                'announcements' => Announcement::count(),
            ],
        ]);
    }
}
