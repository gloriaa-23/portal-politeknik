<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InternshipRequest;
use App\Models\Internship;
use App\Models\Partner;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InternshipController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $internships = Internship::query()
            ->with('partner')
            ->search($search)
            ->when($status === 'tersedia', fn (Builder $query) => $query->open())
            ->when($status === 'ditutup', fn (Builder $query) => $query->closed())
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.lowongan-magang.index', [
            'internships' => $internships,
            'search' => $search,
            'status' => $status,
            'totalInternships' => Internship::query()->count(),
            'openCount' => Internship::query()->open()->count(),
            'closedCount' => Internship::query()->closed()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.lowongan-magang.create', [
            'internship' => new Internship([
                'status' => Internship::STATUS_OPEN,
                'deadline' => now()->addMonth()->toDateString(),
            ]),
            'partners' => Partner::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(InternshipRequest $request): RedirectResponse
    {
        Internship::query()->create($request->validated());

        return redirect()
            ->route('admin.lowongan-magang.index')
            ->with('success', 'Lowongan magang berhasil ditambahkan.');
    }

    public function edit(Internship $internship): View
    {
        return view('admin.lowongan-magang.edit', [
            'internship' => $internship,
            'partners' => Partner::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(InternshipRequest $request, Internship $internship): RedirectResponse
    {
        $internship->update($request->validated());

        return redirect()
            ->route('admin.lowongan-magang.index')
            ->with('success', 'Lowongan magang berhasil diperbarui.');
    }

    public function destroy(Internship $internship): RedirectResponse
    {
        $title = $internship->title;
        $internship->delete();

        return redirect()
            ->route('admin.lowongan-magang.index')
            ->with('success', 'Lowongan magang "'.$title.'" berhasil dihapus.');
    }
}
