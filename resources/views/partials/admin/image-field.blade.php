{{--
    Input unggah gambar dengan pratinjau Alpine.js.
    Parameter: $name, $label, $currentUrl (opsional), $removeName (opsional), $hint (opsional), $accept (opsional).
--}}
@php
    $imageFieldId = $name.'-'.uniqid();
    $acceptTypes = $accept ?? 'image/jpeg,image/png,image/webp';
@endphp
<div x-data="{ preview: null }">
    <label for="{{ $imageFieldId }}" class="field-label">{{ $label }}</label>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start">
        <div class="flex h-24 w-32 shrink-0 items-center justify-center overflow-hidden rounded-md border border-outline-variant bg-background">
            <template x-if="preview">
                <img :src="preview" alt="Pratinjau gambar baru" class="h-full w-full object-cover">
            </template>
            @if ($currentUrl)
                <img x-show="! preview" src="{{ $currentUrl }}" alt="Gambar saat ini" class="h-full w-full object-cover">
            @else
                <span x-show="! preview" class="flex flex-col items-center gap-1 text-outline">
                    <i data-lucide="image" class="h-6 w-6" aria-hidden="true"></i>
                    <span class="text-label-sm">Belum ada gambar</span>
                </span>
            @endif
        </div>
        <div class="min-w-0 flex-1">
            <input id="{{ $imageFieldId }}" type="file" name="{{ $name }}" accept="{{ $acceptTypes }}"
                   class="block w-full text-body-md text-on-surface-variant file:mr-3 file:rounded-md file:border-0 file:bg-primary-container file:px-3.5 file:py-2 file:text-label-md file:text-primary hover:file:bg-primary hover:file:text-on-primary @error($name) field-input-error @enderror"
                   @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null">
            <p class="mt-1.5 text-body-sm text-on-surface-variant">{{ $hint ?? 'Format JPG, PNG, atau WebP. Maksimal 2 MB.' }}</p>
            @error($name)
                <p class="field-error">{{ $message }}</p>
            @enderror
            @if ($currentUrl && ! empty($removeName))
                <label class="mt-2 inline-flex items-center gap-2 text-body-sm text-on-surface-variant">
                    <input type="checkbox" name="{{ $removeName }}" value="1" class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary">
                    <span>Hapus gambar saat ini</span>
                </label>
            @endif
        </div>
    </div>
</div>
