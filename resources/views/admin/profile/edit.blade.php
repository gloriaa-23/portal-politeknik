@extends('layouts.admin')

@section('title', 'Profil Institusi')
@section('page-title', 'Profil Institusi')

@section('content')
    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="space-y-6" novalidate>
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-label-md uppercase tracking-wider text-primary">Manajemen Konten</p>
                <h1 class="mt-1.5 font-headline text-headline-sm text-secondary lg:text-headline-md">Profil Institusi</h1>
                <p class="mt-2 max-w-2xl text-body-md text-on-surface-variant">Perbarui identitas kampus, kontak layanan, sambutan direktur, serta visi dan misi yang tampil di halaman publik.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('profile') }}" target="_blank" rel="noopener" class="btn-secondary">
                    <i data-lucide="external-link" class="h-4 w-4" aria-hidden="true"></i>
                    Lihat Halaman Publik
                </a>
                <button type="submit" class="btn-primary">
                    <i data-lucide="save" class="h-4 w-4" aria-hidden="true"></i>
                    Simpan Perubahan
                </button>
            </div>
        </div>

        {{-- Identitas Institusi --}}
        <section class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm lg:p-6">
            <div class="flex items-center gap-2.5">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-primary-container text-primary"><i data-lucide="landmark" class="h-4 w-4" aria-hidden="true"></i></span>
                <h2 class="font-headline text-title-lg text-secondary">Identitas Institusi</h2>
            </div>
            <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label for="institution_name" class="field-label">Nama Resmi Institusi <span class="text-error">*</span></label>
                    <input id="institution_name" type="text" name="institution_name" value="{{ old('institution_name', $profile->institution_name) }}" required maxlength="150" class="field-input @error('institution_name') field-input-error @enderror">
                    @error('institution_name')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="tagline" class="field-label">Tagline</label>
                    <input id="tagline" type="text" name="tagline" value="{{ old('tagline', $profile->tagline) }}" maxlength="150" class="field-input @error('tagline') field-input-error @enderror">
                    @error('tagline')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="founded_year" class="field-label">Tahun Berdiri</label>
                    <input id="founded_year" type="number" name="founded_year" value="{{ old('founded_year', $profile->founded_year) }}" min="1900" max="{{ (int) date('Y') + 1 }}" class="field-input @error('founded_year') field-input-error @enderror">
                    @error('founded_year')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="accreditation" class="field-label">Peringkat Akreditasi</label>
                    <input id="accreditation" type="text" name="accreditation" value="{{ old('accreditation', $profile->accreditation) }}" maxlength="100" placeholder="Contoh: Unggul" class="field-input @error('accreditation') field-input-error @enderror">
                    @error('accreditation')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label for="history" class="field-label">Sejarah Institusi</label>
                    <textarea id="history" name="history" rows="6" maxlength="5000" class="field-input @error('history') field-input-error @enderror">{{ old('history', $profile->history) }}</textarea>
                    <p class="mt-1.5 text-body-sm text-on-surface-variant">Pisahkan antar paragraf dengan satu baris kosong.</p>
                    @error('history')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        {{-- Kontak & Lokasi --}}
        <section class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm lg:p-6">
            <div class="flex items-center gap-2.5">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-primary-container text-primary"><i data-lucide="phone" class="h-4 w-4" aria-hidden="true"></i></span>
                <h2 class="font-headline text-title-lg text-secondary">Kontak, Lokasi &amp; Media Sosial</h2>
            </div>
            <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="address" class="field-label">Alamat Kampus</label>
                    <textarea id="address" name="address" rows="2" maxlength="500" class="field-input @error('address') field-input-error @enderror">{{ old('address', $profile->address) }}</textarea>
                    @error('address')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="phone" class="field-label">Nomor Telepon Sentral</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone', $profile->phone) }}" maxlength="50" class="field-input @error('phone') field-input-error @enderror">
                    @error('phone')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="partnership_phone" class="field-label">Nomor Telepon Kemitraan</label>
                    <input id="partnership_phone" type="text" name="partnership_phone" value="{{ old('partnership_phone', $profile->partnership_phone) }}" maxlength="50" class="field-input @error('partnership_phone') field-input-error @enderror">
                    @error('partnership_phone')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="field-label">Email Umum</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $profile->email) }}" maxlength="150" class="field-input @error('email') field-input-error @enderror">
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="partnership_email" class="field-label">Email Kemitraan</label>
                    <input id="partnership_email" type="email" name="partnership_email" value="{{ old('partnership_email', $profile->partnership_email) }}" maxlength="150" class="field-input @error('partnership_email') field-input-error @enderror">
                    @error('partnership_email')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="office_hours" class="field-label">Jam Layanan</label>
                    <input id="office_hours" type="text" name="office_hours" value="{{ old('office_hours', $profile->office_hours) }}" maxlength="150" class="field-input @error('office_hours') field-input-error @enderror">
                    @error('office_hours')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="website" class="field-label">Situs Web Resmi</label>
                    <input id="website" type="text" name="website" value="{{ old('website', $profile->website) }}" maxlength="150" class="field-input @error('website') field-input-error @enderror">
                    @error('website')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="instagram" class="field-label">Akun Instagram</label>
                    <input id="instagram" type="text" name="instagram" value="{{ old('instagram', $profile->instagram) }}" maxlength="150" class="field-input @error('instagram') field-input-error @enderror">
                    @error('instagram')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="linkedin" class="field-label">Akun LinkedIn</label>
                    <input id="linkedin" type="text" name="linkedin" value="{{ old('linkedin', $profile->linkedin) }}" maxlength="150" class="field-input @error('linkedin') field-input-error @enderror">
                    @error('linkedin')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="youtube" class="field-label">Kanal YouTube</label>
                    <input id="youtube" type="text" name="youtube" value="{{ old('youtube', $profile->youtube) }}" maxlength="150" class="field-input @error('youtube') field-input-error @enderror">
                    @error('youtube')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="map_label" class="field-label">Label Lokasi Peta</label>
                    <input id="map_label" type="text" name="map_label" value="{{ old('map_label', $profile->map_label) }}" maxlength="200" class="field-input @error('map_label') field-input-error @enderror">
                    @error('map_label')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="map_latitude" class="field-label">Koordinat Lintang</label>
                    <input id="map_latitude" type="text" name="map_latitude" value="{{ old('map_latitude', $profile->map_latitude) }}" maxlength="50" class="field-input @error('map_latitude') field-input-error @enderror">
                    @error('map_latitude')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="map_longitude" class="field-label">Koordinat Bujur</label>
                    <input id="map_longitude" type="text" name="map_longitude" value="{{ old('map_longitude', $profile->map_longitude) }}" maxlength="50" class="field-input @error('map_longitude') field-input-error @enderror">
                    @error('map_longitude')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        {{-- Sambutan Direktur --}}
        <section class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm lg:p-6">
            <div class="flex items-center gap-2.5">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-primary-container text-primary"><i data-lucide="user" class="h-4 w-4" aria-hidden="true"></i></span>
                <h2 class="font-headline text-title-lg text-secondary">Sambutan &amp; Profil Direktur</h2>
            </div>
            <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    @include('partials.admin.image-field', [
                        'name' => 'director_photo',
                        'label' => 'Foto Direktur',
                        'currentUrl' => $director->photoUrl(),
                        'removeName' => 'remove_director_photo',
                        'hint' => 'Format JPG, PNG, atau WebP. Maksimal 2 MB. Disarankan foto potret berlatar netral.',
                    ])
                </div>
                <div>
                    <label for="director_name" class="field-label">Nama Lengkap &amp; Gelar <span class="text-error">*</span></label>
                    <input id="director_name" type="text" name="director_name" value="{{ old('director_name', $director->name) }}" required maxlength="150" class="field-input @error('director_name') field-input-error @enderror">
                    @error('director_name')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="director_position" class="field-label">Jabatan</label>
                    <input id="director_position" type="text" name="director_position" value="{{ old('director_position', $director->position) }}" maxlength="150" class="field-input @error('director_position') field-input-error @enderror">
                    @error('director_position')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="director_period" class="field-label">Periode Jabatan</label>
                    <input id="director_period" type="text" name="director_period" value="{{ old('director_period', $director->period) }}" maxlength="60" placeholder="Contoh: 2022–2026" class="field-input @error('director_period') field-input-error @enderror">
                    @error('director_period')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="director_education" class="field-label">Pendidikan Terakhir</label>
                    <input id="director_education" type="text" name="director_education" value="{{ old('director_education', $director->education) }}" maxlength="150" class="field-input @error('director_education') field-input-error @enderror">
                    @error('director_education')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="director_expertise" class="field-label">Bidang Keahlian</label>
                    <input id="director_expertise" type="text" name="director_expertise" value="{{ old('director_expertise', $director->expertise) }}" maxlength="150" class="field-input @error('director_expertise') field-input-error @enderror">
                    @error('director_expertise')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="director_certification" class="field-label">Sertifikasi Profesi</label>
                    <input id="director_certification" type="text" name="director_certification" value="{{ old('director_certification', $director->certification) }}" maxlength="150" class="field-input @error('director_certification') field-input-error @enderror">
                    @error('director_certification')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label for="director_greeting_title" class="field-label">Judul Sambutan</label>
                    <input id="director_greeting_title" type="text" name="director_greeting_title" value="{{ old('director_greeting_title', $director->greeting_title) }}" maxlength="200" class="field-input @error('director_greeting_title') field-input-error @enderror">
                    @error('director_greeting_title')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label for="director_greeting_body" class="field-label">Teks Sambutan <span class="text-error">*</span></label>
                    <textarea id="director_greeting_body" name="director_greeting_body" rows="6" required maxlength="5000" class="field-input @error('director_greeting_body') field-input-error @enderror">{{ old('director_greeting_body', $director->greeting_body) }}</textarea>
                    <p class="mt-1.5 text-body-sm text-on-surface-variant">Pisahkan antar paragraf dengan satu baris kosong.</p>
                    @error('director_greeting_body')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        {{-- Visi & Misi --}}
        <section class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm lg:p-6">
            <div class="flex items-center gap-2.5">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-primary-container text-primary"><i data-lucide="compass" class="h-4 w-4" aria-hidden="true"></i></span>
                <h2 class="font-headline text-title-lg text-secondary">Visi &amp; Misi Institusi</h2>
            </div>
            <div class="mt-5 grid grid-cols-1 gap-5">
                <div>
                    <label for="vision" class="field-label">Visi Institusi <span class="text-error">*</span></label>
                    <textarea id="vision" name="vision" rows="3" required maxlength="2000" class="field-input @error('vision') field-input-error @enderror">{{ old('vision', $vision) }}</textarea>
                    @error('vision')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="missions_text" class="field-label">Misi Institusi</label>
                    <textarea id="missions_text" name="missions_text" rows="6" maxlength="5000" class="field-input @error('missions_text') field-input-error @enderror">{{ old('missions_text', $missionsText) }}</textarea>
                    <p class="mt-1.5 text-body-sm text-on-surface-variant">Tuliskan satu butir misi per baris. Nomor urut dibuat otomatis.</p>
                    @error('missions_text')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-outline-variant pt-5">
            <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">
                <i data-lucide="save" class="h-4 w-4" aria-hidden="true"></i>
                Simpan Perubahan
            </button>
        </div>
    </form>
@endsection
