@php
    $isEdit = $newsItem->exists;
    $publishedAt = $newsItem->published_at instanceof \DateTimeInterface ? $newsItem->published_at->format('Y-m-d') : $newsItem->published_at;
@endphp
<form method="POST"
      action="{{ $isEdit ? route('admin.berita.update', $newsItem) : route('admin.berita.store') }}"
      enctype="multipart/form-data"
      class="space-y-5"
      novalidate>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="md:col-span-2">
            <label for="title" class="field-label">Judul Berita <span class="text-error">*</span></label>
            <input id="title" type="text" name="title" value="{{ old('title', $newsItem->title) }}" required maxlength="200" class="field-input @error('title') field-input-error @enderror">
            @error('title')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="category" class="field-label">Kategori Berita <span class="text-error">*</span></label>
            <select id="category" name="category" required class="field-input @error('category') field-input-error @enderror">
                @foreach ($categories as $option)
                    <option value="{{ $option }}" @selected(old('category', $newsItem->category) === $option)>{{ $option }}</option>
                @endforeach
            </select>
            @error('category')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="status" class="field-label">Status Publikasi <span class="text-error">*</span></label>
            <select id="status" name="status" required class="field-input @error('status') field-input-error @enderror">
                <option value="Terbit" @selected(old('status', $newsItem->status) === 'Terbit')>Terbit</option>
                <option value="Draft" @selected(old('status', $newsItem->status) === 'Draft')>Draft (belum tampil di publik)</option>
            </select>
            @error('status')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="author" class="field-label">Penulis / Unit Penerbit</label>
            <input id="author" type="text" name="author" value="{{ old('author', $newsItem->author) }}" maxlength="150" placeholder="Contoh: Humas & Kerja Sama" class="field-input @error('author') field-input-error @enderror">
            @error('author')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="published_at" class="field-label">Tanggal Terbit <span class="text-error">*</span></label>
            <input id="published_at" type="date" name="published_at" value="{{ old('published_at', $publishedAt) }}" required class="field-input @error('published_at') field-input-error @enderror">
            @error('published_at')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            <label for="excerpt" class="field-label">Ringkasan Berita</label>
            <textarea id="excerpt" name="excerpt" rows="2" maxlength="500" class="field-input @error('excerpt') field-input-error @enderror">{{ old('excerpt', $newsItem->excerpt) }}</textarea>
            <p class="mt-1.5 text-body-sm text-on-surface-variant">Tampil pada kartu berita dan halaman daftar berita. Maksimal 500 karakter.</p>
            @error('excerpt')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            <label for="content" class="field-label">Isi Berita <span class="text-error">*</span></label>
            <textarea id="content" name="content" rows="12" required maxlength="30000" class="field-input font-mono text-body-md @error('content') field-input-error @enderror">{{ old('content', $newsItem->content) }}</textarea>
            <div class="mt-2 rounded-md bg-background px-3.5 py-2.5 text-body-sm text-on-surface-variant">
                <p class="font-medium text-secondary">Panduan penulisan isi berita:</p>
                <ul class="mt-1 list-disc space-y-0.5 pl-5">
                    <li>Pisahkan antar paragraf dengan satu baris kosong.</li>
                    <li>Awali baris dengan <code class="rounded bg-surface px-1 text-label-sm">## </code> untuk subjudul bagian.</li>
                    <li>Awali baris dengan <code class="rounded bg-surface px-1 text-label-sm">&gt; </code> untuk kutipan.</li>
                    <li>Awali baris dengan <code class="rounded bg-surface px-1 text-label-sm">- </code> untuk daftar poin.</li>
                </ul>
            </div>
            @error('content')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            @include('partials.admin.image-field', [
                'name' => 'image',
                'label' => 'Foto Utama Berita',
                'currentUrl' => $newsItem->imageUrl(),
                'removeName' => 'remove_image',
                'hint' => 'Format JPG, PNG, atau WebP. Maksimal 4 MB. Rasio lanskap 16:9 disarankan.',
            ])
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-outline-variant pt-5">
        <a href="{{ route('admin.berita.index') }}" class="btn-secondary">Batal</a>
        <button type="submit" class="btn-primary">
            <i data-lucide="save" class="h-4 w-4" aria-hidden="true"></i>
            {{ $submitLabel }}
        </button>
    </div>
</form>
