@extends('layouts.admin')

@section('title', 'Lowongan Magang')
@section('page-title', 'Lowongan Magang')

@section('content')
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-label-md uppercase tracking-wider text-primary">Modul Khusus</p>
            <h1 class="mt-1.5 font-headline text-headline-sm text-secondary lg:text-headline-md">Lowongan Magang</h1>
            <p class="mt-2 max-w-2xl text-body-md text-on-surface-variant">Kelola lowongan magang industri dari perusahaan mitra, termasuk status ketersediaan, batas lamaran, dan tautan pendaftaran.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('internships.index') }}" target="_blank" rel="noopener" class="btn-secondary">
                <i data-lucide="external-link" class="h-4 w-4" aria-hidden="true"></i>
                Lihat Halaman Publik
            </a>
            <a href="{{ route('admin.lowongan-magang.create') }}" class="btn-primary">
                <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                Tambah Lowongan
            </a>
        </div>
    </div>

    {{-- Ringkasan Status --}}
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
            <p class="text-label-md text-on-surface-variant">Total Lowongan</p>
            <p class="mt-2 font-display text-headline-md tabular-nums text-secondary">{{ $totalInternships }}</p>
        </div>
        <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
            <p class="flex items-center gap-1.5 text-label-md text-on-surface-variant"><span class="h-2 w-2 rounded-full bg-success" aria-hidden="true"></span>Lowongan Tersedia</p>
            <p class="mt-2 font-display text-headline-md tabular-nums text-success">{{ $openCount }}</p>
        </div>
        <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
            <p class="flex items-center gap-1.5 text-label-md text-on-surface-variant"><span class="h-2 w-2 rounded-full bg-error" aria-hidden="true"></span>Lowongan Ditutup</p>
            <p class="mt-2 font-display text-headline-md tabular-nums text-error">{{ $closedCount }}</p>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.lowongan-magang.index') }}" class="mt-6 rounded-lg border border-outline-variant bg-surface p-4 shadow-sm lg:p-5">
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-6">
                <label for="internship-search" class="field-label">Cari Lowongan</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-outline"><i data-lucide="search" class="h-4 w-4" aria-hidden="true"></i></span>
                    <input id="internship-search" type="search" name="q" value="{{ $search }}" placeholder="Judul posisi, perusahaan, atau lokasi..." class="field-input pl-10">
                </div>
            </div>
            <div class="lg:col-span-3">
                <label for="internship-status" class="field-label">Status Lowongan</label>
                <select id="internship-status" name="status" class="field-input">
                    <option value="">Semua Status</option>
                    <option value="tersedia" @selected($status === 'tersedia')>Tersedia</option>
                    <option value="ditutup" @selected($status === 'ditutup')>Ditutup</option>
                </select>
            </div>
            <div class="flex gap-3 lg:col-span-3">
                <button type="submit" class="btn-primary flex-1">
                    <i data-lucide="filter" class="h-4 w-4" aria-hidden="true"></i>
                    Terapkan
                </button>
                @if ($search !== '' || $status !== '')
                    <a href="{{ route('admin.lowongan-magang.index') }}" class="btn-secondary px-3.5" title="Reset filter" aria-label="Reset filter">
                        <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>

    <div class="mt-6 overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-outline-variant px-5 py-4">
            <h2 class="font-headline text-title-lg text-secondary">Daftar Lowongan Magang</h2>
            <p class="text-body-sm text-on-surface-variant">Menampilkan {{ $internships->firstItem() ?? 0 }}&ndash;{{ $internships->lastItem() ?? 0 }} dari {{ $internships->total() }} lowongan</p>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table min-w-[920px]">
                <thead>
                    <tr>
                        <th>Posisi Magang</th>
                        <th>Mitra Industri</th>
                        <th>Lokasi &amp; Durasi</th>
                        <th>Batas Lamaran</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($internships as $item)
                        <tr>
                            <td>
                                <p class="text-title-sm text-secondary">{{ $item->title }}</p>
                                @if ($item->target_majors)
                                    <p class="mt-0.5 text-body-sm text-on-surface-variant">{{ $item->target_majors }}</p>
                                @endif
                            </td>
                            <td class="text-on-surface-variant">{{ $item->partner->name }}</td>
                            <td class="text-on-surface-variant">
                                <p>{{ $item->location }}</p>
                                <p class="mt-0.5 text-body-sm">{{ $item->duration }}</p>
                            </td>
                            <td class="whitespace-nowrap tabular-nums text-on-surface-variant">{{ $item->deadline?->translatedFormat('d M Y') }}</td>
                            <td class="whitespace-nowrap">@include('partials.status-badge', ['internship' => $item])</td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.lowongan-magang.edit', $item) }}" class="inline-flex items-center gap-1.5 rounded-md border border-outline-variant px-3 py-1.5 text-label-md text-secondary transition-colors hover:border-primary hover:text-primary">
                                        <i data-lucide="pencil" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                        Edit
                                    </a>
                                    @include('partials.admin.delete-dialog', [
                                        'action' => route('admin.lowongan-magang.destroy', $item),
                                        'title' => $item->title,
                                    ])
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center">
                                <i data-lucide="search-x" class="mx-auto h-8 w-8 text-outline" aria-hidden="true"></i>
                                <p class="mt-3 text-title-md text-secondary">Data lowongan magang tidak ditemukan</p>
                                <p class="mt-1 text-body-md text-on-surface-variant">Ubah kata kunci pencarian atau tambahkan lowongan magang baru.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $internships->links() }}</div>
@endsection
