<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Internship;
use App\Models\News;
use App\Models\Partner;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'partners' => Partner::query()->count(),
            'internships' => Internship::query()->count(),
            'open_internships' => Internship::query()->open()->count(),
            'closed_internships' => Internship::query()->closed()->count(),
            'study_programs' => StudyProgram::query()->count(),
            'd3_programs' => StudyProgram::query()->where('degree_level', 'D3')->count(),
            'd4_programs' => StudyProgram::query()->where('degree_level', 'D4')->count(),
            'news' => News::query()->count(),
            'news_published' => News::query()->published()->count(),
            'announcements' => Announcement::query()->count(),
            'announcements_active' => Announcement::query()->active()->count(),
            'facilities' => Facility::query()->count(),
        ];

        $recentInternships = Internship::query()
            ->with('partner')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $activities = collect();

        foreach (News::query()->latest('updated_at')->limit(3)->get() as $news) {
            $activities->push([
                'label' => 'Berita "'.$news->title.'" diperbarui.',
                'time' => $news->updated_at,
                'icon' => 'newspaper',
                'url' => route('admin.berita.edit', $news),
            ]);
        }

        foreach (Announcement::query()->latest('updated_at')->limit(3)->get() as $announcement) {
            $activities->push([
                'label' => 'Pengumuman "'.$announcement->title.'" diperbarui.',
                'time' => $announcement->updated_at,
                'icon' => 'megaphone',
                'url' => route('admin.pengumuman.edit', $announcement),
            ]);
        }

        foreach (Partner::query()->latest('updated_at')->limit(3)->get() as $partner) {
            $activities->push([
                'label' => 'Data mitra '.$partner->name.' diperbarui.',
                'time' => $partner->updated_at,
                'icon' => 'handshake',
                'url' => route('admin.mitra-industri.edit', $partner),
            ]);
        }

        foreach (Internship::query()->latest('updated_at')->limit(3)->get() as $internship) {
            $activities->push([
                'label' => 'Lowongan "'.$internship->title.'" diperbarui.',
                'time' => $internship->updated_at,
                'icon' => 'briefcase',
                'url' => route('admin.lowongan-magang.edit', $internship),
            ]);
        }

        $activities = $activities->sortByDesc('time')->take(6)->values();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentInternships' => $recentInternships,
            'activities' => $activities,
        ]);
    }
}
