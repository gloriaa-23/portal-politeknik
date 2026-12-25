<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $category = trim((string) $request->query('kategori', ''));

        $facilities = Facility::query()
            ->ordered()
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->paginate(6)
            ->withQueryString();

        $categories = Facility::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('public.facilities.index', [
            'facilities' => $facilities,
            'categories' => $categories,
            'category' => $category,
            'totalFacilities' => Facility::query()->count(),
        ]);
    }
}
