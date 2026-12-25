@php
    $isEdit = $partner->exists;
@endphp
<form method="POST"
      action="{{ $isEdit ? route('admin.mitra-industri.update', $partner) : route('admin.mitra-industri.store') }}"
      enctype="multipart/form-data"
      class="space-y-6"
      novalidate>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <section class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm lg:p-6">
        <div class="flex items-center gap-2.5">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-primary-container text-primary"><i data-lucide="handshake" class="h-4 w-4" aria-hidden="true"></i></span>
            <h2 class="font-headline text-title-lg text-secondary">Informasi Perusahaan Mitra</h2>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="name" class="field-label">Nama Perusahaan <span class="text-error">*</span></label>
                <input id="name" type="text" name="name" value="{{ old('name', $partner->name) }}" required maxlength="150" placeholder="Contoh: PT Nusantara Cloud Indonesia" class="field-input @error('name') field-input-error @enderror">
                @error('name')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="industry" class="field-label">Kategori Industri <span class="text-error">*</span></label>
                <select id="industry" name="industry" required class="field-input @error('industry') field-input-error @enderror">
                    <option value="">Pilih kategori industri</option>
                    @foreach ($industries as $option)
                        <option value="{{ $option }}" @selected(old('industry', $partner->industry) === $option)>{{ $option }}</option>
                    @endforeach
                </select>
                @error('industry')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="location" class="field-label">Lokasi <span class="text-error">*</span></label>
                <input id="location" type="text" name="location" value="{{ old('location', $partner->location) }}" required maxlength="150" placeholder="Contoh: Jakarta Selatan" class="field-input @error('location') field-input-error @enderror">
                @error('location')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="website" class="field-label">Situs Web Resmi</label>
                <input id="website" type="url" name="website" value="{{ old('website', $partner->website) }}" maxlength="255" placeholder="https://perusahaan.co.id" class="field-input @error('website') field-input-error @enderror">
                <p class="mt-1.5 text-body-sm text-on-surface-variant">Harus diawali <code class="rounded bg-background px-1 text-label-sm">http://</code> atau <code class="rounded bg-background px-1 text-label-sm">https://</code>.</p>
                @error('website')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="partnership_year" class="field-label">Mitra Sejak Tahun</label>
                <input id="partnership_year" type="number" name="partnership_year" value="{{ old('partnership_year', $partner->partnership_year) }}" min="1980" max="{{ (int) date('Y') + 1 }}" placeholder="{{ (int) date('Y') }}" class="field-input @error('partnership_year') field-input-error @enderror">
                @error('partnership_year')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label for="description" class="field-label">Deskripsi Kemitraan <span class="text-error">*</span></label>
                <textarea id="description" name="description" rows="5" required maxlength="2000" class="field-input @error('description') field-input-error @enderror">{{ old('description', $partner->description) }}</textarea>
                <p class="mt-1.5 text-body-sm text-on-surface-variant">Jelaskan bentuk kerja sama, program magang, dan kontribusi perusahaan mitra. Maksimal 2000 karakter.</p>
                @error('description')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                @include('partials.admin.image-field', [
                    'name' => 'logo',
                    'label' => 'Logo Perusahaan',
                    'currentUrl' => $partner->logoUrl(),
                    'removeName' => 'remove_logo',
                    'hint' => 'Format JPG, PNG, atau WebP. Maksimal 2 MB. Gunakan gambar persegi dengan latar polos. Bila kosong, inisial perusahaan ditampilkan otomatis.',
                ])
            </div>
        </div>
    </section>

    <div class="flex flex-wrap items-center justify-end gap-3">
        <a href="{{ route('admin.mitra-industri.index') }}" class="btn-secondary">Batal</a>
        <button type="submit" class="btn-primary">
            <i data-lucide="save" class="h-4 w-4" aria-hidden="true"></i>
            {{ $submitLabel }}
        </button>
    </div>
</form>
