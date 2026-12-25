@php
    $isEdit = $internship->exists;
    $deadlineValue = $internship->deadline instanceof \DateTimeInterface ? $internship->deadline->format('Y-m-d') : $internship->deadline;
@endphp
<form method="POST"
      action="{{ $isEdit ? route('admin.lowongan-magang.update', $internship) : route('admin.lowongan-magang.store') }}"
      class="space-y-6"
      novalidate>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <section class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm lg:p-6">
        <div class="flex items-center gap-2.5">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-primary-container text-primary"><i data-lucide="briefcase" class="h-4 w-4" aria-hidden="true"></i></span>
            <h2 class="font-headline text-title-lg text-secondary">Informasi Lowongan Magang</h2>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <label for="partner_id" class="field-label">Perusahaan Mitra <span class="text-error">*</span></label>
                <select id="partner_id" name="partner_id" required class="field-input @error('partner_id') field-input-error @enderror">
                    <option value="">Pilih perusahaan mitra</option>
                    @foreach ($partners as $partner)
                        <option value="{{ $partner->id }}" @selected((int) old('partner_id', $internship->partner_id) === $partner->id)>{{ $partner->name }}</option>
                    @endforeach
                </select>
                @error('partner_id')<p class="field-error">{{ $message }}</p>@enderror
                @if ($partners->isEmpty())
                    <p class="mt-1.5 text-body-sm text-warning">Belum ada mitra industri. <a href="{{ route('admin.mitra-industri.create') }}" class="text-primary underline">Tambahkan mitra terlebih dahulu</a>.</p>
                @endif
            </div>

            <div>
                <label for="title" class="field-label">Judul Posisi Magang <span class="text-error">*</span></label>
                <input id="title" type="text" name="title" value="{{ old('title', $internship->title) }}" required maxlength="200" placeholder="Contoh: Backend Developer Intern" class="field-input @error('title') field-input-error @enderror">
                @error('title')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="location" class="field-label">Lokasi Penempatan <span class="text-error">*</span></label>
                <input id="location" type="text" name="location" value="{{ old('location', $internship->location) }}" required maxlength="150" placeholder="Contoh: Jakarta Selatan (Hybrid)" class="field-input @error('location') field-input-error @enderror">
                @error('location')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="duration" class="field-label">Durasi Magang <span class="text-error">*</span></label>
                <input id="duration" type="text" name="duration" value="{{ old('duration', $internship->duration) }}" required maxlength="60" placeholder="Contoh: 6 Bulan" class="field-input @error('duration') field-input-error @enderror">
                @error('duration')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="deadline" class="field-label">Batas Akhir Pendaftaran <span class="text-error">*</span></label>
                <input id="deadline" type="date" name="deadline" value="{{ old('deadline', $deadlineValue) }}" required class="field-input @error('deadline') field-input-error @enderror">
                <p class="mt-1.5 text-body-sm text-on-surface-variant">Lowongan otomatis dianggap ditutup bila tanggal ini sudah terlewati.</p>
                @error('deadline')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="status" class="field-label">Status Lowongan <span class="text-error">*</span></label>
                <select id="status" name="status" required class="field-input @error('status') field-input-error @enderror">
                    <option value="Tersedia" @selected(old('status', $internship->status) === 'Tersedia')>Tersedia</option>
                    <option value="Ditutup" @selected(old('status', $internship->status) === 'Ditutup')>Ditutup</option>
                </select>
                @error('status')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="quota" class="field-label">Kuota Mahasiswa</label>
                <input id="quota" type="number" name="quota" value="{{ old('quota', $internship->quota) }}" min="1" max="500" placeholder="Contoh: 4" class="field-input @error('quota') field-input-error @enderror">
                @error('quota')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="target_majors" class="field-label">Program Studi Sasaran</label>
                <input id="target_majors" type="text" name="target_majors" value="{{ old('target_majors', $internship->target_majors) }}" maxlength="255" placeholder="Contoh: D3 TI / D4 TRPL" class="field-input @error('target_majors') field-input-error @enderror">
                @error('target_majors')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label for="application_url" class="field-label">URL Pendaftaran Eksternal</label>
                <input id="application_url" type="url" name="application_url" value="{{ old('application_url', $internship->application_url) }}" maxlength="500" placeholder="https://karier.perusahaan.co.id/magang/posisi" class="field-input @error('application_url') field-input-error @enderror">
                <p class="mt-1.5 text-body-sm text-on-surface-variant">Harus diawali <code class="rounded bg-background px-1 text-label-sm">http://</code> atau <code class="rounded bg-background px-1 text-label-sm">https://</code>. Tombol daftar pada halaman publik akan mengarah ke tautan ini.</p>
                @error('application_url')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label for="description" class="field-label">Deskripsi Pekerjaan <span class="text-error">*</span></label>
                <textarea id="description" name="description" rows="10" required maxlength="10000" class="field-input @error('description') field-input-error @enderror">{{ old('description', $internship->description) }}</textarea>
                <div class="mt-2 rounded-md bg-background px-3.5 py-2.5 text-body-sm text-on-surface-variant">
                    <p class="font-medium text-secondary">Format penulisan deskripsi:</p>
                    <ul class="mt-1 list-disc space-y-0.5 pl-5">
                        <li>Tulis paragraf pembuka terlebih dahulu.</li>
                        <li>Tinggalkan satu baris kosong, lalu tulis daftar tanggung jawab utama satu poin per baris.</li>
                        <li>Paragraf pembuka dan daftar tanggung jawab akan ditampilkan terpisah pada halaman detail lowongan.</li>
                    </ul>
                </div>
                @error('description')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label for="requirements" class="field-label">Persyaratan Mahasiswa <span class="text-error">*</span></label>
                <textarea id="requirements" name="requirements" rows="6" required maxlength="10000" class="field-input @error('requirements') field-input-error @enderror">{{ old('requirements', $internship->requirements) }}</textarea>
                <p class="mt-1.5 text-body-sm text-on-surface-variant">Tuliskan satu persyaratan per baris. Nomor atau tanda strip di awal baris akan dirapikan otomatis.</p>
                @error('requirements')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label for="benefits_text" class="field-label">Manfaat Program Magang</label>
                <textarea id="benefits_text" name="benefits_text" rows="5" maxlength="5000" class="field-input @error('benefits_text') field-input-error @enderror">{{ old('benefits_text', $internship->benefitsText()) }}</textarea>
                <p class="mt-1.5 text-body-sm text-on-surface-variant">Satu manfaat per baris dengan format <code class="rounded bg-background px-1 text-label-sm">Judul Manfaat | Deskripsi singkat</code>.</p>
                @error('benefits_text')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>
    </section>

    <div class="flex flex-wrap items-center justify-end gap-3">
        <a href="{{ route('admin.lowongan-magang.index') }}" class="btn-secondary">Batal</a>
        <button type="submit" class="btn-primary">
            <i data-lucide="save" class="h-4 w-4" aria-hidden="true"></i>
            {{ $submitLabel }}
        </button>
    </div>
</form>
