@php
    $isEdit = $announcementItem->exists;
    $publishedAt = $announcementItem->published_at instanceof \DateTimeInterface ? $announcementItem->published_at->format('Y-m-d') : $announcementItem->published_at;
@endphp
<form method="POST"
      action="{{ $isEdit ? route('admin.pengumuman.update', $announcementItem) : route('admin.pengumuman.store') }}"
      enctype="multipart/form-data"
      class="space-y-5"
      novalidate>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="md:col-span-2">
            <label for="title" class="field-label">Judul Pengumuman <span class="text-error">*</span></label>
            <input id="title" type="text" name="title" value="{{ old('title', $announcementItem->title) }}" required maxlength="200" class="field-input @error('title') field-input-error @enderror">
            @error('title')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="number" class="field-label">Nomor Surat Resmi</label>
            <input id="number" type="text" name="number" value="{{ old('number', $announcementItem->number) }}" maxlength="100" placeholder="Contoh: 142/PCT-PKI/V/2026" class="field-input @error('number') field-input-error @enderror">
            @error('number')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="category" class="field-label">Kategori Pengumuman <span class="text-error">*</span></label>
            <select id="category" name="category" required class="field-input @error('category') field-input-error @enderror">
                @foreach ($categories as $option)
                    <option value="{{ $option }}" @selected(old('category', $announcementItem->category) === $option)>{{ $option }}</option>
                @endforeach
            </select>
            @error('category')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="publisher" class="field-label">Unit Penerbit</label>
            <input id="publisher" type="text" name="publisher" value="{{ old('publisher', $announcementItem->publisher) }}" maxlength="150" placeholder="Contoh: Bagian Administrasi Akademik" class="field-input @error('publisher') field-input-error @enderror">
            @error('publisher')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="status" class="field-label">Status Pengumuman <span class="text-error">*</span></label>
            <select id="status" name="status" required class="field-input @error('status') field-input-error @enderror">
                <option value="Berlaku" @selected(old('status', $announcementItem->status) === 'Berlaku')>Berlaku</option>
                <option value="Tidak Berlaku" @selected(old('status', $announcementItem->status) === 'Tidak Berlaku')>Tidak Berlaku</option>
            </select>
            @error('status')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="published_at" class="field-label">Tanggal Publikasi <span class="text-error">*</span></label>
            <input id="published_at" type="date" name="published_at" value="{{ old('published_at', $publishedAt) }}" required class="field-input @error('published_at') field-input-error @enderror">
            @error('published_at')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            <label for="excerpt" class="field-label">Ringkasan Pengumuman</label>
            <textarea id="excerpt" name="excerpt" rows="2" maxlength="500" class="field-input @error('excerpt') field-input-error @enderror">{{ old('excerpt', $announcementItem->excerpt) }}</textarea>
            <p class="mt-1.5 text-body-sm text-on-surface-variant">Tampil pada daftar pengumuman. Maksimal 500 karakter.</p>
            @error('excerpt')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            <label for="content" class="field-label">Isi Pengumuman <span class="text-error">*</span></label>
            <textarea id="content" name="content" rows="12" required maxlength="30000" class="field-input font-mono text-body-md @error('content') field-input-error @enderror">{{ old('content', $announcementItem->content) }}</textarea>
            <div class="mt-2 rounded-md bg-background px-3.5 py-2.5 text-body-sm text-on-surface-variant">
                <p class="font-medium text-secondary">Panduan penulisan isi pengumuman:</p>
                <ul class="mt-1 list-disc space-y-0.5 pl-5">
                    <li>Pisahkan antar paragraf dengan satu baris kosong.</li>
                    <li>Awali baris dengan <code class="rounded bg-surface px-1 text-label-sm">## </code> untuk subjudul bagian.</li>
                    <li>Awali baris dengan <code class="rounded bg-surface px-1 text-label-sm">- </code> untuk daftar poin (jadwal, persyaratan, dan sebagainya).</li>
                </ul>
            </div>
            @error('content')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            <label for="attachment" class="field-label">Lampiran Dokumen (Opsional)</label>
            <input id="attachment" type="file" name="attachment" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                   class="block w-full text-body-md text-on-surface-variant file:mr-3 file:rounded-md file:border-0 file:bg-primary-container file:px-3.5 file:py-2 file:text-label-md file:text-primary hover:file:bg-primary hover:file:text-on-primary @error('attachment') field-input-error @enderror">
            <p class="mt-1.5 text-body-sm text-on-surface-variant">Format PDF, DOC, atau DOCX. Maksimal 5 MB.</p>
            @error('attachment')<p class="field-error">{{ $message }}</p>@enderror

            @if ($announcementItem->attachment)
                <div class="mt-3 flex flex-wrap items-center justify-between gap-3 rounded-md border border-outline-variant bg-background px-3.5 py-2.5">
                    <p class="flex min-w-0 items-center gap-2 text-body-sm text-secondary">
                        <i data-lucide="paperclip" class="h-4 w-4 shrink-0 text-primary" aria-hidden="true"></i>
                        <span class="truncate">Lampiran saat ini: {{ basename($announcementItem->attachment) }}</span>
                    </p>
                    <label class="inline-flex shrink-0 items-center gap-2 text-body-sm text-error">
                        <input type="checkbox" name="remove_attachment" value="1" class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary">
                        <span>Hapus lampiran</span>
                    </label>
                </div>
            @endif
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-outline-variant pt-5">
        <a href="{{ route('admin.pengumuman.index') }}" class="btn-secondary">Batal</a>
        <button type="submit" class="btn-primary">
            <i data-lucide="save" class="h-4 w-4" aria-hidden="true"></i>
            {{ $submitLabel }}
        </button>
    </div>
</form>
