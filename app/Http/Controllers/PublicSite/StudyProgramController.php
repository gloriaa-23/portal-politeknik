<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Internship;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $programs = StudyProgram::query()->ordered()->get();

        return view('public.study-programs.index', [
            'programs' => $programs,
            'd3Count' => $programs->where('degree_level', 'D3')->count(),
            'd4Count' => $programs->where('degree_level', 'D4')->count(),
        ]);
    }

    public function show(StudyProgram $studyProgram): View
    {
        $keywords = $studyProgram->internshipKeywords();

        $relatedInternships = Internship::query()
            ->with('partner')
            ->where(function (Builder $query) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $query->orWhere('target_majors', 'like', '%'.$keyword.'%');
                }
            })
            ->orderByDesc('deadline')
            ->limit(3)
            ->get();

        return view('public.study-programs.show', [
            'program' => $studyProgram,
            'relatedInternships' => $relatedInternships,
            'otherPrograms' => StudyProgram::query()->ordered()->whereKeyNot($studyProgram->getKey())->limit(3)->get(),
        ]);
    }
}
