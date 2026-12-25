@extends('layouts.app')

@section('title', 'Mitra Industri — Portal Politeknik Cipta Teknologi')
@section('meta_description', 'Direktori perusahaan mitra industri Politeknik Cipta Teknologi beserta kategori industri, lokasi, dan profil kemitraan.')

@section('content')
    @include('partials.page-header', [
        'items' => ['Mitra Industri' => null],
        'eyebrow' => 'Jejaring Kemitraan',
        'title' => 'Mitra Industri',
        'description' => 'Politeknik Cipta Teknologi membangun kemitraan strategis dengan perusahaan teknologi, manufaktur, energi, serta kantor akuntan publik untuk menyelaraskan kurikulum vokasi, menghadirkan dosen praktisi, dan menyalurkan mahasiswa ke program magang bersertifikat.',
    ])

    <section class="bg-background py-8 lg:py-12">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-lg">
            {{-- Statistik --}}
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="rounded-lg border border-outline-variant bg-surface p-4 lg:p-5">
                    <p class="font-display text-headline-md tabular-nums text-primary lg:text-headline-lg">{{ $totalPartners }}</p>
                    <p class="mt-1 text-body-sm text-on-surface-variant lg:text-body-md">Perusahaan Mitra Aktif</p>
                </div>
                <div class="rounded-lg border border-outline-variant bg-surface p-4 lg:p-5">
                    <p class="font-display text-headline-md tabular-nums text-primary lg:text-headline-lg">{{ $totalIndustries }}</p>
                    <p class="mt-1 text-body-sm text-on-surface-variant lg:text-body-md">Sektor Industri Utama</p>
                </div>
                <div class="rounded-lg border border-outline-variant bg-surface p-4 lg:p-5">
                    <p class="font-display text-headline-md tabular-nums text-primary lg:text-headline-lg">320+</p>
                    <p class="mt-1 text-body-sm text-on-surface-variant lg:text-body-md">Mahasiswa Magang / Tahun</p>
                </div>
                <div class="rounded-lg border border-outline-variant bg-surface p-4 lg:p-5">
                    <p class="font-display text-headline-md tabular-nums text-primary lg:text-headline-lg">18</p>
                    <p class="mt-1 text-body-sm text-on-surface-variant lg:text-body-md">Kurikulum Bersama Industri</p>
                </div>
            </div>

            {{-- Filter --}}
            <form method="GET" action="{{ route('partners.index') }}" class="mt-6 rounded-lg border border-outline-variant bg-surface p-4 lg:p-5">
                <div class="grid grid-cols-1 gap-4 lg:grid-cols-12 lg:items-end">
                    <div class="lg:col-span-6">
                        <label for="partner-search" class="field-label">Cari Perusahaan Mitra</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-outline">
                                <i data-lucide="search" class="h-4 w-4" aria-hidden="true"></i>
                            </span>
                            <input id="partner-search" type="search" name="q" value="{{ $search }}" placeholder="Nama perusahaan, industri, atau lokasi..." class="field-input pl-10">
                        </div>
                    </div>
                    <div class="lg:col-span-4">
                        <label for="partner-category" class="field-label">Kategori Industri</label>
                        <select id="partner-category" name="kategori" class="field-input">
                            <option value="">Semua Kategori Industri</option>
                            @foreach ($categories as $item)
                                <option value="{{ $item }}" @selected($category === $item)>{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-3 lg:col-span-2">
                        <button type="submit" class="btn-primary flex-1">
                            <i data-lucide="filter" class="h-4 w-4" aria-hidden="true"></i>
                            Terapkan
                        </button>
                        @if ($search !== '' || $category !== '')
                            <a href="{{ route('partners.index') }}" class="btn-secondary px-3.5" title="Reset pencarian" aria-label="Reset pencarian dan filter">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-2 text-body-md text-on-surface-variant">
                <p>Menampilkan {{ $partners->firstItem() ?? 0 }}&ndash;{{ $partners->lastItem() ?? 0 }} dari {{ $partners->total() }} perusahaan mitra industri</p>
                <p>Diurutkan berdasarkan kemitraan terbaru</p>
            </div>

            {{-- Daftar Mitra --}}
            @if ($partners->count() > 0)
                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($partners as $partner)
                        <article class="flex flex-col rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-md border border-outline-variant bg-surface">
                                        @include('partials.partner-logo', ['partner' => $partner])
                                    </div>
                                    <div class="min-w-0">
                                        <h2 class="font-headline text-title-lg text-secondary">{{ $partner->name }}</h2>
                                        <p class="mt-0.5 flex items-center gap-1 text-body-sm text-on-surface-variant">
                                            <i data-lucide="map-pin" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                            {{ $partner->location }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-primary-container px-2.5 py-1 text-label-sm text-primary">{{ $partner->industry }}</span>
                                <span class="rounded-full bg-background px-2.5 py-1 text-label-sm text-on-surface-variant">{{ $partner->internships_count }} Lowongan</span>
                            </div>

                            <p class="mt-3 flex-1 text-body-md text-on-surface-variant">{{ $partner->description }}</p>

                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-outline-variant pt-4">
                                <span class="text-body-sm text-on-surface-variant">
                                    @if ($partner->partnership_year)
                                        Mitra sejak {{ $partner->partnership_year }}
                                    @else
                                        Mitra industri resmi
                                    @endif
                                </span>
                                @if ($partner->website)
                                    <a href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-label-md text-primary hover:underline">
                                        Kunjungi Situs
                                        <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $partners->links() }}
                </div>
            @else
                <div class="mt-6 rounded-lg border border-dashed border-outline-variant bg-surface px-6 py-12 text-center">
                    <i data-lucide="search-x" class="mx-auto h-10 w-10 text-outline" aria-hidden="true"></i>
                    <h2 class="mt-4 font-headline text-title-lg text-secondary">Mitra Industri Tidak Ditemukan</h2>
                    <p class="mx-auto mt-2 max-w-lg text-body-md text-on-surface-variant">Belum ada perusahaan mitra yang sesuai dengan kata kunci atau kategori industri yang Anda pilih.</p>
                    <a href="{{ route('partners.index') }}" class="btn-primary mt-5">
                        <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                        Reset Pencarian &amp; Filter
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
