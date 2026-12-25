<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $category = trim((string) $request->query('kategori', ''));
        $selectedSlug = trim((string) $request->query('pengumuman', ''));

        $announcements = Announcement::query()
            ->latestPublished()
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->paginate(6)
            ->withQueryString();

        $selected = null;
        if ($selectedSlug !== '') {
            $selected = Announcement::query()->where('slug', $selectedSlug)->first();
        }
        $selected ??= $announcements->first();

        $categories = Announcement::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('public.announcements.index', [
            'announcements' => $announcements,
            'selected' => $selected,
            'categories' => $categories,
            'category' => $category,
            'totalAnnouncements' => Announcement::query()->count(),
        ]);
    }
}
