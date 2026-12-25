<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        return $this->listing($request);
    }

    public function create(Request $request): View
    {
        return $this->listing($request, new Announcement([
            'category' => Announcement::CATEGORIES[0],
            'status' => 'Berlaku',
            'published_at' => now()->toDateString(),
            'publisher' => 'Pusat Karier & Kemitraan Industri',
        ]));
    }

    public function store(AnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['attachment'] = $request->hasFile('attachment')
            ? $this->storeUpload($request->file('attachment'), 'announcements')
            : null;

        Announcement::query()->create($data);

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Request $request, Announcement $announcement): View
    {
        return $this->listing($request, $announcement);
    }

    public function update(AnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $oldAttachment = $announcement->attachment;

        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $this->storeUpload($request->file('attachment'), 'announcements');
        } elseif ($request->boolean('remove_attachment')) {
            $data['attachment'] = null;
        } else {
            unset($data['attachment']);
        }

        $announcement->update($data);

        // Hapus lampiran lama HANYA setelah update database berhasil
        if ($request->hasFile('attachment') || $request->boolean('remove_attachment')) {
            $this->deleteUpload($oldAttachment);
        }

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $this->deleteUpload($announcement->attachment);
        $announcement->delete();

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function listing(Request $request, ?Announcement $editing = null): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('kategori', ''));

        $announcements = Announcement::query()
            ->when($search !== '', fn ($query) => $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', '%'.$search.'%')
                    ->orWhere('number', 'like', '%'.$search.'%');
            }))
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.pengumuman.index', [
            'announcements' => $announcements,
            'editing' => $editing,
            'showForm' => $editing !== null,
            'search' => $search,
            'category' => $category,
            'categories' => Announcement::CATEGORIES,
        ]);
    }
}