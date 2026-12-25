<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PartnerRequest;
use App\Models\Partner;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $industry = trim((string) $request->query('kategori', ''));

        $partners = Partner::query()
            ->withCount('internships')
            ->search($search)
            ->when($industry !== '', fn ($query) => $query->where('industry', $industry))
            ->orderByDesc('partnership_year')
            ->orderBy('name')
            ->paginate(8)
            ->withQueryString();

        $industryCounts = Partner::query()
            ->selectRaw('industry, COUNT(*) as total')
            ->groupBy('industry')
            ->pluck('total', 'industry');

        return view('admin.mitra-industri.index', [
            'partners' => $partners,
            'search' => $search,
            'industry' => $industry,
            'industries' => Partner::INDUSTRIES,
            'industryCounts' => $industryCounts,
            'totalPartners' => Partner::query()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.mitra-industri.create', [
            'partner' => new Partner(['partnership_year' => (int) date('Y')]),
            'industries' => Partner::INDUSTRIES,
        ]);
    }

    public function store(PartnerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['logo'] = $request->hasFile('logo')
            ? $this->storeUpload($request->file('logo'), 'partners')
            : null;

        Partner::query()->create($data);

        return redirect()
            ->route('admin.mitra-industri.index')
            ->with('success', 'Mitra industri berhasil ditambahkan.');
    }

    public function edit(Partner $partner): View
    {
        return view('admin.mitra-industri.edit', [
            'partner' => $partner->loadCount('internships'),
            'industries' => Partner::INDUSTRIES,
        ]);
    }

    public function update(PartnerRequest $request, Partner $partner): RedirectResponse
    {
        $oldLogo = $partner->logo;

        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->storeUpload($request->file('logo'), 'partners');
        } elseif ($request->boolean('remove_logo')) {
            $data['logo'] = null;
        } else {
            unset($data['logo']);
        }

        $partner->update($data);

        // Hapus gambar lama HANYA setelah update database berhasil
        if ($request->hasFile('logo') || $request->boolean('remove_logo')) {
            $this->deleteUpload($oldLogo);
        }

        return redirect()
            ->route('admin.mitra-industri.index')
            ->with('success', 'Mitra industri berhasil diperbarui.');
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        if ($partner->internships()->exists()) {
            return back()->with(
                'error',
                'Mitra "'.$partner->name.'" tidak dapat dihapus karena masih memiliki data lowongan magang. Hapus atau pindahkan lowongan terlebih dahulu.'
            );
        }

        $name = $partner->name;
        $this->deleteUpload($partner->logo);
        $partner->delete();

        return redirect()
            ->route('admin.mitra-industri.index')
            ->with('success', 'Mitra industri "'.$name.'" berhasil dihapus.');
    }
}