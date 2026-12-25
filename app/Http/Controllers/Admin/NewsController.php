<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\News;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        return $this->listing($request);
    }

    public function create(Request $request): View
    {
        return $this->listing($request, new News([
            'category' => News::CATEGORIES[0],
            'status' => 'Terbit',
            'published_at' => now()->toDateString(),
            'author' => $request->user()?->name,
        ]));
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $request->hasFile('image')
            ? $this->storeUpload($request->file('image'), 'news')
            : null;

        News::query()->create($data);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Request $request, News $news): View
    {
        return $this->listing($request, $news);
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $oldImage = $news->image;

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeUpload($request->file('image'), 'news');
        } elseif ($request->boolean('remove_image')) {
            $data['image'] = null;
        } else {
            unset($data['image']);
        }

        $news->update($data);

        // Hapus gambar lama HANYA setelah update database berhasil
        if ($request->hasFile('image') || $request->boolean('remove_image')) {
            $this->deleteUpload($oldImage);
        }

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $this->deleteUpload($news->image);
        $news->delete();

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    private function listing(Request $request, ?News $editing = null): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('kategori', ''));

        $news = News::query()
            ->search($search)
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.berita.index', [
            'newsList' => $news,
            'editing' => $editing,
            'showForm' => $editing !== null,
            'search' => $search,
            'category' => $category,
            'categories' => News::CATEGORIES,
        ]);
    }
}