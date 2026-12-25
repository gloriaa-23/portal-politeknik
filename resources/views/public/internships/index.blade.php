@extends('layouts.app')

@section('title', 'Lowongan Magang — Portal Politeknik Cipta Teknologi')
@section('meta_description', 'Lowongan magang industri resmi bagi mahasiswa Politeknik Cipta Teknologi dari perusahaan mitra terverifikasi.')

@section('content')
    @include('partials.page-header', [
        'items' => ['Lowongan Magang' => null],
        'eyebrow' => 'Karier & Penempatan',
        'title' => 'Lowongan Magang',
        'description' => 'Temukan peluang praktik kerja industri resmi bagi mahasiswa D3 dan D4 Politeknik Cipta Teknologi. Seluruh lowongan telah terverifikasi bersama perusahaan mitra industri dengan pembimbing lapangan dan sertifikat kompetensi.',
    ])

    <section class="bg-background py-8 lg:py-12">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-lg">
            <div class="flex flex-wrap items-center gap-3">
                <span class="badge-open px-3 py-1.5 text-label-md">
                    <span class="h-1.5 w-1.5 rounded-full bg-success" aria-hidden="true"></span>
                    {{ $openCount }} Lowongan Tersedia
                </span>
                <span class="badge-closed px-3 py-1.5 text-label-md">
                    <span class="h-1.5 w-1.5 rounded-full bg-error" aria-hidden="true"></span>
                    {{ $closedCount }} Ditutup
                </span>
            </div>

            {{-- Filter --}}
            <form method="GET" action="{{ route('internships.index') }}" class="mt-5 rounded-lg border border-outline-variant bg-surface p-4 lg:p-5">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-12 lg:items-end">
                    <div class="lg:col-span-4">
                        <label for="internship-search" class="field-label">Cari Lowongan</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-outline">
                                <i data-lucide="search" class="h-4 w-4" aria-hidden="true"></i>
                            </span>
                            <input id="internship-search" type="search" name="q" value="{{ $search }}" placeholder="Judul posisi, perusahaan, atau lokasi..." class="field-input pl-10">
                        </div>
                    </div>
                    <div class="lg:col-span-3">
                        <label for="internship-partner" class="field-label">Perusahaan Mitra</label>
                        <select id="internship-partner" name="mitra" class="field-input">
                            <option value="">Semua Perusahaan</option>
                            @foreach ($partners as $partner)
                                <option value="{{ $partner->id }}" @selected((int) $partnerId === $partner->id)>{{ $partner->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="lg:col-span-2">
                        <label for="internship-location" class="field-label">Lokasi</label>
                        <select id="internship-location" name="lokasi" class="field-input">
                            <option value="">Semua Lokasi</option>
                            @foreach ($locations as $item)
                                <option value="{{ $item }}" @selected($location === $item)>{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="lg:col-span-2">
                        <label for="internship-status" class="field-label">Status Lowongan</label>
                        <select id="internship-status" name="status" class="field-input">
                            <option value="">Semua Status</option>
                            <option value="tersedia" @selected($status === 'tersedia')>Tersedia</option>
                            <option value="ditutup" @selected($status === 'ditutup')>Ditutup</option>
                        </select>
                    </div>
                    <div class="flex gap-2 lg:col-span-1">
                        <button type="submit" class="btn-primary flex-1 px-3.5" title="Terapkan filter" aria-label="Terapkan filter">
                            <i data-lucide="filter" class="h-4 w-4" aria-hidden="true"></i>
                        </button>
                        @if ($search !== '' || $partnerId || $location !== '' || $status !== '')
                            <a href="{{ route('internships.index') }}" class="btn-secondary px-3.5" title="Reset filter" aria-label="Reset filter">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-2 text-body-md text-on-surface-variant">
                <p>Menampilkan {{ $internships->firstItem() ?? 0 }}&ndash;{{ $internships->lastItem() ?? 0 }} dari {{ $internships->total() }} lowongan magang</p>
                <p>Diurutkan berdasarkan batas lamaran terdekat</p>
            </div>

            @if ($internships->count() > 0)
                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($internships as $internship)
                        <article class="flex flex-col rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-md border border-outline-variant bg-surface">
                                        @include('partials.partner-logo', ['partner' => $internship->partner])
                                    </div>
                                    <p class="text-body-sm text-on-surface-variant">{{ $internship->partner->name }}</p>
                                </div>
                                @include('partials.status-badge', ['internship' => $internship])
                            </div>

                            <h2 class="mt-4 font-headline text-title-lg text-secondary">
                                <a href="{{ route('internships.show', $internship) }}" class="transition-colors hover:text-primary">{{ $internship->title }}</a>
                            </h2>

                            <div class="mt-3 space-y-1.5 text-body-md text-on-surface-variant">
                                <p class="flex items-start gap-2">
                                    <i data-lucide="map-pin" class="mt-1 h-4 w-4 shrink-0 text-primary" aria-hidden="true"></i>
                                    <span>{{ $internship->location }}</span>
                                </p>
                                <p class="flex items-start gap-2">
                                    <i data-lucide="clock" class="mt-1 h-4 w-4 shrink-0 text-primary" aria-hidden="true"></i>
                                    <span>Durasi: {{ $internship->duration }}</span>
                                </p>
                                <p class="flex items-start gap-2">
                                    <i data-lucide="calendar-clock" class="mt-1 h-4 w-4 shrink-0 text-primary" aria-hidden="true"></i>
                                    <span>Batas Lamaran: {{ $internship->deadline->translatedFormat('d F Y') }}</span>
                                </p>
                            </div>

                            <div class="mt-4 flex flex-1 items-end justify-between gap-3 border-t border-outline-variant pt-4">
                                <span class="rounded bg-background px-2.5 py-1 text-label-sm text-on-surface-variant">{{ $internship->target_majors ?? 'Semua Program Studi' }}</span>
                                <a href="{{ route('internships.show', $internship) }}" class="inline-flex items-center gap-1.5 text-label-md text-primary hover:underline">
                                    Lihat Detail
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $internships->links() }}
                </div>
            @else
                <div class="mt-6 rounded-lg border border-dashed border-outline-variant bg-surface px-6 py-12 text-center">
                    <i data-lucide="search-x" class="mx-auto h-10 w-10 text-outline" aria-hidden="true"></i>
                    <h2 class="mt-4 font-headline text-title-lg text-secondary">Lowongan Magang Tidak Ditemukan</h2>
                    <p class="mx-auto mt-2 max-w-lg text-body-md text-on-surface-variant">Belum ada lowongan magang yang sesuai dengan filter Anda. Reset filter untuk melihat semua lowongan.</p>
                    <a href="{{ route('internships.index') }}" class="btn-primary mt-5">
                        <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                        Reset Filter
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
