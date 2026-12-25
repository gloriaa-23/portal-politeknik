<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('kategori', ''));

        $partners = Partner::query()
            ->withCount('internships')
            ->search($search)
            ->when($category !== '', fn ($query) => $query->where('industry', $category))
            ->orderByDesc('partnership_year')
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        $categories = Partner::query()
            ->select('industry')
            ->distinct()
            ->orderBy('industry')
            ->pluck('industry');

        return view('public.partners.index', [
            'partners' => $partners,
            'categories' => $categories,
            'search' => $search,
            'category' => $category,
            'totalPartners' => Partner::query()->count(),
            'totalIndustries' => $categories->count(),
        ]);
    }
}
