<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        return $this->listing($request);
    }

    public function create(Request $request): View
    {
        return $this->listing($request, new StudyProgram([
            'degree_level' => 'D3',
            'accreditation' => 'Unggul',
            'duration_semesters' => 6,
            'credits' => 108,
            'sort_order' => (int) StudyProgram::query()->max('sort_order') + 1,
        ]));
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $request->hasFile('image')
            ? $this->storeUpload($request->file('image'), 'study-programs')
            : null;

        StudyProgram::query()->create($data);

        return redirect()
            ->route('admin.program-studi.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(Request $request, StudyProgram $studyProgram): View
    {
        return $this->listing($request, $studyProgram);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $oldImage = $studyProgram->image;

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeUpload($request->file('image'), 'study-programs');
        } elseif ($request->boolean('remove_image')) {
            $data['image'] = null;
        } else {
            unset($data['image']);
        }

        $studyProgram->update($data);

        // Hapus gambar lama HANYA setelah update database berhasil
        if ($request->hasFile('image') || $request->boolean('remove_image')) {
            $this->deleteUpload($oldImage);
        }

        return redirect()
            ->route('admin.program-studi.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $this->deleteUpload($studyProgram->image);
        $studyProgram->delete();

        return redirect()
            ->route('admin.program-studi.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }

    private function listing(Request $request, ?StudyProgram $editing = null): View
    {
        $search = trim((string) $request->query('q', ''));
        $degree = trim((string) $request->query('jenjang', ''));

        $programs = StudyProgram::query()
            ->ordered()
            ->when($search !== '', fn ($query) => $query->where('name', 'like', '%'.$search.'%'))
            ->when($degree !== '', fn ($query) => $query->where('degree_level', $degree))
            ->paginate(8)
            ->withQueryString();

        return view('admin.program-studi.index', [
            'programs' => $programs,
            'editing' => $editing,
            'showForm' => $editing !== null,
            'search' => $search,
            'degree' => $degree,
        ]);
    }
}