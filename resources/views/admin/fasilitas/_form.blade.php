@php
    $isEdit = $facilityItem->exists;
@endphp
<form method="POST"
      action="{{ $isEdit ? route('admin.fasilitas.update', $facilityItem) : route('admin.fasilitas.store') }}"
      enctype="multipart/form-data"
      class="space-y-5"
      novalidate>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="md:col-span-2">
            <label for="name" class="field-label">Nama Fasilitas <span class="text-error">*</span></label>
            <input id="name" type="text" name="name" value="{{ old('name', $facilityItem->name) }}" required maxlength="150" class="field-input @error('name') field-input-error @enderror">
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="category" class="field-label">Kategori Fasilitas <span class="text-error">*</span></label>
            <select id="category" name="category" required class="field-input @error('category') field-input-error @enderror">
                @foreach ($categories as $option)
                    <option value="{{ $option }}" @selected(old('category', $facilityItem->category) === $option)>{{ $option }}</option>
                @endforeach
            </select>
            @error('category')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="building_location" class="field-label">Lokasi Gedung</label>
            <input id="building_location" type="text" name="building_location" value="{{ old('building_location', $facilityItem->building_location) }}" maxlength="150" placeholder="Contoh: Gedung B, Lantai 2" class="field-input @error('building_location') field-input-error @enderror">
            @error('building_location')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="capacity" class="field-label">Kapasitas</label>
            <input id="capacity" type="text" name="capacity" value="{{ old('capacity', $facilityItem->capacity) }}" maxlength="100" placeholder="Contoh: 40 Mahasiswa / Ruang" class="field-input @error('capacity') field-input-error @enderror">
            @error('capacity')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="sort_order" class="field-label">Urutan Tampil</label>
            <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $facilityItem->sort_order ?? 0) }}" min="0" max="999" class="field-input @error('sort_order') field-input-error @enderror">
            @error('sort_order')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            <label for="description" class="field-label">Deskripsi Fasilitas <span class="text-error">*</span></label>
            <textarea id="description" name="description" rows="4" required maxlength="3000" class="field-input @error('description') field-input-error @enderror">{{ old('description', $facilityItem->description) }}</textarea>
            @error('description')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            @include('partials.admin.image-field', [
                'name' => 'image',
                'label' => 'Foto Fasilitas',
                'currentUrl' => $facilityItem->imageUrl(),
                'removeName' => 'remove_image',
                'hint' => 'Format JPG, PNG, atau WebP. Maksimal 4 MB. Rasio lanskap 16:10 disarankan.',
            ])
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-outline-variant pt-5">
        <a href="{{ route('admin.fasilitas.index') }}" class="btn-secondary">Batal</a>
        <button type="submit" class="btn-primary">
            <i data-lucide="save" class="h-4 w-4" aria-hidden="true"></i>
            {{ $submitLabel }}
        </button>
    </div>
</form>
