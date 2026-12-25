@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')
    <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-label-md uppercase tracking-wider text-primary">Ringkasan Sistem</p>
            <h1 class="mt-1.5 font-headline text-headline-sm text-secondary lg:text-headline-md">Selamat Datang, {{ auth()->user()->name }}</h1>
            <p class="mt-2 max-w-2xl text-body-md text-on-surface-variant">Pantau data kemitraan industri, lowongan magang mahasiswa, program studi, serta publikasi resmi kampus dari satu pusat kendali.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.lowongan-magang.create') }}" class="btn-primary">
                <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                Tambah Lowongan
            </a>
            <a href="{{ route('admin.mitra-industri.create') }}" class="btn-secondary">
                <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                Tambah Mitra
            </a>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
        <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-label-md text-on-surface-variant">Mitra Industri</span>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-primary-container text-primary"><i data-lucide="handshake" class="h-4 w-4" aria-hidden="true"></i></span>
            </div>
            <p class="mt-3 font-display text-headline-lg tabular-nums text-secondary">{{ $stats['partners'] }}</p>
            <p class="mt-1 text-body-sm text-on-surface-variant">Perusahaan mitra terdaftar</p>
        </div>
        <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-label-md text-on-surface-variant">Lowongan Magang</span>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-primary-container text-primary"><i data-lucide="briefcase" class="h-4 w-4" aria-hidden="true"></i></span>
            </div>
            <p class="mt-3 font-display text-headline-lg tabular-nums text-secondary">{{ $stats['internships'] }}</p>
            <p class="mt-1 text-body-sm text-on-surface-variant">{{ $stats['open_internships'] }} aktif &bull; {{ $stats['closed_internships'] }} ditutup</p>
        </div>
        <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-label-md text-on-surface-variant">Program Studi</span>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-primary-container text-primary"><i data-lucide="graduation-cap" class="h-4 w-4" aria-hidden="true"></i></span>
            </div>
            <p class="mt-3 font-display text-headline-lg tabular-nums text-secondary">{{ $stats['study_programs'] }}</p>
            <p class="mt-1 text-body-sm text-on-surface-variant">{{ $stats['d3_programs'] }} D3 &bull; {{ $stats['d4_programs'] }} Sarjana Terapan</p>
        </div>
        <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-label-md text-on-surface-variant">Berita Kampus</span>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-primary-container text-primary"><i data-lucide="newspaper" class="h-4 w-4" aria-hidden="true"></i></span>
            </div>
            <p class="mt-3 font-display text-headline-lg tabular-nums text-secondary">{{ $stats['news'] }}</p>
            <p class="mt-1 text-body-sm text-on-surface-variant">{{ $stats['news_published'] }} berita terbit</p>
        </div>
        <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-label-md text-on-surface-variant">Pengumuman</span>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-primary-container text-primary"><i data-lucide="megaphone" class="h-4 w-4" aria-hidden="true"></i></span>
            </div>
            <p class="mt-3 font-display text-headline-lg tabular-nums text-secondary">{{ $stats['announcements'] }}</p>
            <p class="mt-1 text-body-sm text-on-surface-variant">{{ $stats['announcements_active'] }} pengumuman berlaku</p>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-12">
        {{-- Lowongan Terbaru --}}
        <div class="xl:col-span-8">
            <div class="overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-outline-variant px-5 py-4">
                    <h2 class="font-headline text-title-lg text-secondary">Lowongan Magang Terbaru</h2>
                    <a href="{{ route('admin.lowongan-magang.index') }}" class="inline-flex items-center gap-1.5 text-label-md text-primary hover:underline">
                        Kelola Semua Lowongan
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="admin-table min-w-[640px]">
                        <thead>
                            <tr>
                                <th>Posisi Magang</th>
                                <th>Mitra Industri</th>
                                <th>Lokasi</th>
                                <th>Batas Akhir</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentInternships as $internship)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.lowongan-magang.edit', $internship) }}" class="text-title-sm text-secondary hover:text-primary">{{ $internship->title }}</a>
                                    </td>
                                    <td class="text-on-surface-variant">{{ $internship->partner->name }}</td>
                                    <td class="text-on-surface-variant">{{ $internship->location }}</td>
                                    <td class="whitespace-nowrap text-on-surface-variant">{{ $internship->deadline->translatedFormat('d M Y') }}</td>
                                    <td>@include('partials.status-badge', ['internship' => $internship])</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-on-surface-variant">Belum ada data lowongan magang.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Aktivitas & Aksi Cepat --}}
        <div class="space-y-6 xl:col-span-4">
            <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
                <h2 class="font-headline text-title-lg text-secondary">Aktivitas Terbaru</h2>
                <ul class="mt-4 space-y-4">
                    @forelse ($activities as $activity)
                        <li class="flex items-start gap-3">
                            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-primary-container text-primary">
                                <i data-lucide="{{ $activity['icon'] }}" class="h-4 w-4" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <a href="{{ $activity['url'] }}" class="text-body-md text-on-surface hover:text-primary">{{ $activity['label'] }}</a>
                                <p class="mt-0.5 text-body-sm text-on-surface-variant">{{ $activity['time']?->translatedFormat('d M Y, H:i') }} WIB</p>
                            </div>
                        </li>
                    @empty
                        <li class="text-body-md text-on-surface-variant">Belum ada aktivitas tercatat.</li>
                    @endforelse
                </ul>
            </div>

            <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
                <h2 class="font-headline text-title-lg text-secondary">Aksi Cepat</h2>
                <div class="mt-4 grid grid-cols-2 gap-3">
                    <a href="{{ route('admin.berita.index') }}" class="flex flex-col items-start gap-2 rounded-md border border-outline-variant p-3.5 transition-colors hover:border-primary hover:bg-primary-container/40">
                        <i data-lucide="newspaper" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                        <span class="text-title-sm text-secondary">Kelola Berita</span>
                    </a>
                    <a href="{{ route('admin.pengumuman.index') }}" class="flex flex-col items-start gap-2 rounded-md border border-outline-variant p-3.5 transition-colors hover:border-primary hover:bg-primary-container/40">
                        <i data-lucide="megaphone" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                        <span class="text-title-sm text-secondary">Pengumuman</span>
                    </a>
                    <a href="{{ route('admin.program-studi.index') }}" class="flex flex-col items-start gap-2 rounded-md border border-outline-variant p-3.5 transition-colors hover:border-primary hover:bg-primary-container/40">
                        <i data-lucide="graduation-cap" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                        <span class="text-title-sm text-secondary">Program Studi</span>
                    </a>
                    <a href="{{ route('admin.fasilitas.index') }}" class="flex flex-col items-start gap-2 rounded-md border border-outline-variant p-3.5 transition-colors hover:border-primary hover:bg-primary-container/40">
                        <i data-lucide="building-2" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                        <span class="text-title-sm text-secondary">Fasilitas</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
