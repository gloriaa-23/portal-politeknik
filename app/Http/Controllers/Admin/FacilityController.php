<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        return $this->listing($request);
    }

    public function create(Request $request): View
    {
        return $this->listing($request, new Facility([
            'category' => Facility::CATEGORIES[0],
            'sort_order' => (int) Facility::query()->max('sort_order') + 1,
        ]));
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $request->hasFile('image')
            ? $this->storeUpload($request->file('image'), 'facilities')
            : null;

        Facility::query()->create($data);

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Request $request, Facility $facility): View
    {
        return $this->listing($request, $facility);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $oldImage = $facility->image;

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeUpload($request->file('image'), 'facilities');
        } elseif ($request->boolean('remove_image')) {
            $data['image'] = null;
        } else {
            unset($data['image']);
        }

        $facility->update($data);

        // Hapus gambar lama HANYA setelah update database berhasil
        if ($request->hasFile('image') || $request->boolean('remove_image')) {
            $this->deleteUpload($oldImage);
        }

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->deleteUpload($facility->image);
        $facility->delete();

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas berhasil dihapus.');
    }

    private function listing(Request $request, ?Facility $editing = null): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('kategori', ''));

        $facilities = Facility::query()
            ->ordered()
            ->when($search !== '', fn ($query) => $query->where('name', 'like', '%'.$search.'%'))
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->paginate(8)
            ->withQueryString();

        return view('admin.fasilitas.index', [
            'facilities' => $facilities,
            'editing' => $editing,
            'showForm' => $editing !== null,
            'search' => $search,
            'category' => $category,
            'categories' => Facility::CATEGORIES,
        ]);
    }
}