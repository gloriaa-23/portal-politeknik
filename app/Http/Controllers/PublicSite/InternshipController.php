<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Internship;
use App\Models\Partner;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class InternshipController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $partnerId = $request->integer('mitra') ?: null;
        $location = trim((string) $request->query('lokasi', ''));
        $status = trim((string) $request->query('status', ''));

        $internships = Internship::query()
            ->with('partner')
            ->search($search)
            ->when($partnerId, fn (Builder $query) => $query->where('partner_id', $partnerId))
            ->when($location !== '', fn (Builder $query) => $query->where('location', $location))
            ->when($status === 'tersedia', fn (Builder $query) => $query->open())
            ->when($status === 'ditutup', fn (Builder $query) => $query->closed())
            ->orderBy('deadline')
            ->orderBy('title')
            ->paginate(9)
            ->withQueryString();

        return view('public.internships.index', [
            'internships' => $internships,
            'partners' => Partner::query()->orderBy('name')->get(['id', 'name']),
            'locations' => Internship::query()->select('location')->distinct()->orderBy('location')->pluck('location'),
            'search' => $search,
            'partnerId' => $partnerId,
            'location' => $location,
            'status' => $status,
            'openCount' => Internship::query()->open()->count(),
            'closedCount' => Internship::query()->closed()->count(),
        ]);
    }

    public function show(Internship $internship): View
    {
        $internship->load('partner');

        $related = Internship::query()
            ->with('partner')
            ->whereKeyNot($internship->getKey())
            ->where(function (Builder $query) use ($internship) {
                $query->where('partner_id', $internship->partner_id);

                if (filled($internship->target_majors)) {
                    $query->orWhere('target_majors', $internship->target_majors);
                }
            })
            ->orderByDesc('deadline')
            ->limit(3)
            ->get();

        return view('public.internships.show', [
            'internship' => $internship,
            'related' => $related,
        ]);
    }
}
