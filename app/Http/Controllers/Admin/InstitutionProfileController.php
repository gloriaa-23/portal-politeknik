<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InstitutionProfileRequest;
use App\Models\DirectorMessage;
use App\Models\InstitutionProfile;
use App\Models\VisionMission;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class InstitutionProfileController extends Controller
{
    use HandlesUploads;

    public function edit(): View
    {
        $profile = InstitutionProfile::current();
        $director = DirectorMessage::current() ?? new DirectorMessage([
            'position' => 'Direktur Politeknik Cipta Teknologi',
            'is_active' => true,
        ]);

        return view('admin.profile.edit', [
            'profile' => $profile,
            'director' => $director,
            'vision' => VisionMission::visionText() ?? '',
            'missionsText' => implode("\n", VisionMission::missionList()),
        ]);
    }

    public function update(InstitutionProfileRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $data) {
            $profile = InstitutionProfile::query()->firstOrNew([]);

            $profile->fill([
                'institution_name' => $data['institution_name'],
                'tagline' => $data['tagline'] ?? null,
                'founded_year' => $data['founded_year'] ?? null,
                'accreditation' => $data['accreditation'] ?? null,
                'history' => $data['history'] ?? null,
                'address' => $data['address'] ?? null,
                'phone' => $data['phone'] ?? null,
                'partnership_phone' => $data['partnership_phone'] ?? null,
                'email' => $data['email'] ?? null,
                'partnership_email' => $data['partnership_email'] ?? null,
                'office_hours' => $data['office_hours'] ?? null,
                'website' => $data['website'] ?? null,
                'instagram' => $data['instagram'] ?? null,
                'linkedin' => $data['linkedin'] ?? null,
                'youtube' => $data['youtube'] ?? null,
                'map_label' => $data['map_label'] ?? null,
                'map_latitude' => $data['map_latitude'] ?? null,
                'map_longitude' => $data['map_longitude'] ?? null,
            ]);
            $profile->save();

            $director = DirectorMessage::current() ?? new DirectorMessage;
            $director->fill([
                'name' => $data['director_name'],
                'position' => $data['director_position'] ?? 'Direktur Politeknik Cipta Teknologi',
                'period' => $data['director_period'] ?? null,
                'greeting_title' => $data['director_greeting_title'] ?? null,
                'greeting_body' => $data['director_greeting_body'],
                'education' => $data['director_education'] ?? null,
                'expertise' => $data['director_expertise'] ?? null,
                'certification' => $data['director_certification'] ?? null,
                'is_active' => true,
            ]);

            if ($request->hasFile('director_photo')) {
                // Simpan foto baru terlebih dahulu sebelum menghapus yang lama
                $oldDirectorPhoto = $director->photo;
                $director->photo = $this->storeUpload($request->file('director_photo'), 'directors');
                $director->save();

                // Hapus foto lama HANYA setelah unggah baru dan save berhasil
                $this->deleteUpload($oldDirectorPhoto);
            } elseif ($request->boolean('remove_director_photo')) {
                $oldDirectorPhoto = $director->photo;
                $director->photo = null;
                $director->save();

                // Hapus foto lama setelah dihapus dari model
                $this->deleteUpload($oldDirectorPhoto);
            }

            DirectorMessage::query()->whereKeyNot($director->getKey())->update(['is_active' => false]);

            VisionMission::query()->where('type', VisionMission::TYPE_VISION)->delete();
            VisionMission::query()->create([
                'type' => VisionMission::TYPE_VISION,
                'content' => $data['vision'],
                'sort_order' => 0,
            ]);

            VisionMission::query()->where('type', VisionMission::TYPE_MISSION)->delete();
            foreach ($request->missionList() as $index => $mission) {
                VisionMission::query()->create([
                    'type' => VisionMission::TYPE_MISSION,
                    'content' => $mission,
                    'sort_order' => $index + 1,
                ]);
            }
        });

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Profil institusi berhasil diperbarui.');
    }
}