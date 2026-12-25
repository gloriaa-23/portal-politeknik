<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\InstitutionProfile;
use Illuminate\Contracts\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('public.contact', [
            'profile' => InstitutionProfile::current(),
        ]);
    }
}
