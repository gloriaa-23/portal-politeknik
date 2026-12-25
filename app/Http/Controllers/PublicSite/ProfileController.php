<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\DirectorMessage;
use App\Models\InstitutionProfile;
use App\Models\VisionMission;
use Illuminate\Contracts\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        return view('public.profile', [
            'profile' => InstitutionProfile::current(),
            'director' => DirectorMessage::current(),
            'vision' => VisionMission::visionText(),
            'missions' => VisionMission::missionList(),
        ]);
    }
}
