<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\DirectorMessage;
use App\Models\Facility;
use App\Models\InstitutionProfile;
use App\Models\Internship;
use App\Models\News;
use App\Models\Partner;
use App\Models\StudyProgram;
use App\Models\VisionMission;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $profile = InstitutionProfile::current();
        $director = DirectorMessage::current();

        $studyPrograms = StudyProgram::query()->ordered()->get();
        $partners = Partner::query()
            ->withCount('internships')
            ->orderByDesc('partnership_year')
            ->orderBy('name')
            ->limit(4)
            ->get();

        $internships = Internship::query()
            ->with('partner')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $news = News::query()->published()->latestPublished()->limit(3)->get();
        $announcements = Announcement::query()->latestPublished()->limit(4)->get();
        $facilities = Facility::query()->ordered()->limit(5)->get();

        $stats = [
            'study_programs' => $studyPrograms->count(),
            'partners' => Partner::query()->count(),
            'internships' => Internship::query()->count(),
            'open_internships' => Internship::query()->open()->count(),
        ];

        return view('public.home', [
            'profile' => $profile,
            'director' => $director,
            'vision' => VisionMission::visionText(),
            'missions' => VisionMission::missionList(),
            'studyPrograms' => $studyPrograms,
            'partners' => $partners,
            'internships' => $internships,
            'news' => $news,
            'announcements' => $announcements,
            'facilities' => $facilities,
            'stats' => $stats,
        ]);
    }
}
