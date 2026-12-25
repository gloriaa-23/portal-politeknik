<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\News;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('kategori', ''));

        $featured = News::query()->published()->latestPublished()->first();

        $news = News::query()
            ->published()
            ->search($search)
            ->when($category !== '', fn (Builder $query) => $query->where('category', $category))
            ->when($featured && $search === '' && $category === '', fn (Builder $query) => $query->whereKeyNot($featured->getKey()))
            ->latestPublished()
            ->paginate(6)
            ->withQueryString();

        $categories = News::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('public.news.index', [
            'featured' => $featured,
            'news' => $news,
            'categories' => $categories,
            'search' => $search,
            'category' => $category,
            'totalNews' => News::query()->published()->count(),
        ]);
    }

    public function show(News $news): View
    {
        abort_unless($news->status === 'Terbit', 404);

        $related = News::query()
            ->published()
            ->whereKeyNot($news->getKey())
            ->where('category', $news->category)
            ->latestPublished()
            ->limit(3)
            ->get();

        if ($related->count() < 3) {
            $related = $related->concat(
                News::query()
                    ->published()
                    ->whereKeyNot($news->getKey())
                    ->whereNotIn('id', $related->pluck('id'))
                    ->latestPublished()
                    ->limit(3 - $related->count())
                    ->get()
            );
        }

        return view('public.news.show', [
            'news' => $news,
            'related' => $related,
            'latestAnnouncements' => Announcement::query()->latestPublished()->limit(3)->get(),
        ]);
    }
}
