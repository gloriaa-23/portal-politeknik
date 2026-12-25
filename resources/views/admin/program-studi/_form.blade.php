@php
    $isEdit = $program->exists;
@endphp
<form method="POST"
      action="{{ $isEdit ? route('admin.program-studi.update', $program) : route('admin.program-studi.store') }}"
      enctype="multipart/form-data"
      class="space-y-5"
      novalidate>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="md:col-span-2">
            <label for="name" class="field-label">Nama Program Studi <span class="text-error">*</span></label>
            <input id="name" type="text" name="name" value="{{ old('name', $program->name) }}" required maxlength="150" class="field-input @error('name') field-input-error @enderror">
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="degree_level" class="field-label">Jenjang <span class="text-error">*</span></label>
            <select id="degree_level" name="degree_level" required class="field-input @error('degree_level') field-input-error @enderror">
                <option value="D3" @selected(old('degree_level', $program->degree_level) === 'D3')>Diploma III (D3)</option>
                <option value="D4" @selected(old('degree_level', $program->degree_level) === 'D4')>Sarjana Terapan (D4)</option>
            </select>
            @error('degree_level')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="accreditation" class="field-label">Peringkat Akreditasi</label>
            <input id="accreditation" type="text" name="accreditation" value="{{ old('accreditation', $program->accreditation) }}" maxlength="60" placeholder="Contoh: Unggul" class="field-input @error('accreditation') field-input-error @enderror">
            @error('accreditation')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="duration_semesters" class="field-label">Durasi Studi (Semester) <span class="text-error">*</span></label>
            <input id="duration_semesters" type="number" name="duration_semesters" value="{{ old('duration_semesters', $program->duration_semesters) }}" required min="1" max="12" class="field-input @error('duration_semesters') field-input-error @enderror">
            @error('duration_semesters')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="credits" class="field-label">Jumlah SKS</label>
            <input id="credits" type="number" name="credits" value="{{ old('credits', $program->credits) }}" min="1" max="200" class="field-input @error('credits') field-input-error @enderror">
            @error('credits')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="degree_title" class="field-label">Gelar Lulusan</label>
            <input id="degree_title" type="text" name="degree_title" value="{{ old('degree_title', $program->degree_title) }}" maxlength="60" placeholder="Contoh: A.Md.Kom." class="field-input @error('degree_title') field-input-error @enderror">
            @error('degree_title')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="internship_scheme" class="field-label">Skema Magang Industri</label>
            <input id="internship_scheme" type="text" name="internship_scheme" value="{{ old('internship_scheme', $program->internship_scheme) }}" maxlength="100" placeholder="Contoh: 1 Semester Industri" class="field-input @error('internship_scheme') field-input-error @enderror">
            @error('internship_scheme')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            <label for="short_description" class="field-label">Deskripsi Singkat <span class="text-error">*</span></label>
            <textarea id="short_description" name="short_description" rows="2" required maxlength="500" class="field-input @error('short_description') field-input-error @enderror">{{ old('short_description', $program->short_description) }}</textarea>
            <p class="mt-1.5 text-body-sm text-on-surface-variant">Tampil pada kartu program studi di halaman publik.</p>
            @error('short_description')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            <label for="description" class="field-label">Deskripsi Lengkap</label>
            <textarea id="description" name="description" rows="5" maxlength="10000" class="field-input @error('description') field-input-error @enderror">{{ old('description', $program->description) }}</textarea>
            <p class="mt-1.5 text-body-sm text-on-surface-variant">Pisahkan antar paragraf dengan satu baris kosong.</p>
            @error('description')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            <label for="competencies_text" class="field-label">Kompetensi Lulusan</label>
            <textarea id="competencies_text" name="competencies_text" rows="5" maxlength="5000" class="field-input @error('competencies_text') field-input-error @enderror">{{ old('competencies_text', $program->competenciesText()) }}</textarea>
            <p class="mt-1.5 text-body-sm text-on-surface-variant">Satu kompetensi per baris.</p>
            @error('competencies_text')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            <label for="career_prospects_text" class="field-label">Peluang Karier</label>
            <textarea id="career_prospects_text" name="career_prospects_text" rows="5" maxlength="5000" class="field-input @error('career_prospects_text') field-input-error @enderror">{{ old('career_prospects_text', $program->careerProspectsText()) }}</textarea>
            <p class="mt-1.5 text-body-sm text-on-surface-variant">Satu profesi per baris dengan format <code class="rounded bg-background px-1 py-0.5 text-label-sm">Nama Profesi | Deskripsi singkat</code>.</p>
            @error('career_prospects_text')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            <label for="supporting_facilities_text" class="field-label">Fasilitas Pendukung</label>
            <textarea id="supporting_facilities_text" name="supporting_facilities_text" rows="4" maxlength="5000" class="field-input @error('supporting_facilities_text') field-input-error @enderror">{{ old('supporting_facilities_text', $program->facilitiesText()) }}</textarea>
            <p class="mt-1.5 text-body-sm text-on-surface-variant">Satu fasilitas per baris.</p>
            @error('supporting_facilities_text')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            <label for="certification" class="field-label">Sertifikasi Kompetensi</label>
            <textarea id="certification" name="certification" rows="2" maxlength="1000" class="field-input @error('certification') field-input-error @enderror">{{ old('certification', $program->certification) }}</textarea>
            @error('certification')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="sort_order" class="field-label">Urutan Tampil</label>
            <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $program->sort_order ?? 0) }}" min="0" max="999" class="field-input @error('sort_order') field-input-error @enderror">
            @error('sort_order')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            @include('partials.admin.image-field', [
                'name' => 'image',
                'label' => 'Foto Program Studi',
                'currentUrl' => $program->imageUrl(),
                'removeName' => 'remove_image',
                'hint' => 'Format JPG, PNG, atau WebP. Maksimal 3 MB. Rasio lanskap 16:9 disarankan.',
            ])
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-outline-variant pt-5">
        <a href="{{ route('admin.program-studi.index') }}" class="btn-secondary">Batal</a>
        <button type="submit" class="btn-primary">
            <i data-lucide="save" class="h-4 w-4" aria-hidden="true"></i>
            {{ $submitLabel }}
        </button>
    </div>
</form>
