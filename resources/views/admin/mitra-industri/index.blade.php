@extends('layouts.admin')

@section('title', 'Mitra Industri')
@section('page-title', 'Mitra Industri')

@section('content')
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-label-md uppercase tracking-wider text-primary">Modul Khusus</p>
            <h1 class="mt-1.5 font-headline text-headline-sm text-secondary lg:text-headline-md">Mitra Industri</h1>
            <p class="mt-2 max-w-2xl text-body-md text-on-surface-variant">Kelola direktori perusahaan mitra industri beserta kategori, lokasi, logo, dan tautan situs resminya.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('partners.index') }}" target="_blank" rel="noopener" class="btn-secondary">
                <i data-lucide="external-link" class="h-4 w-4" aria-hidden="true"></i>
                Lihat Halaman Publik
            </a>
            <a href="{{ route('admin.mitra-industri.create') }}" class="btn-primary">
                <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                Tambah Mitra
            </a>
        </div>
    </div>

    {{-- Ringkasan Kategori --}}
    <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 xl:grid-cols-6">
        <div class="rounded-lg border border-outline-variant bg-surface p-4 shadow-sm">
            <p class="text-label-md text-on-surface-variant">Total Mitra</p>
            <p class="mt-2 font-display text-headline-md tabular-nums text-primary">{{ $totalPartners }}</p>
        </div>
        @foreach ($industries as $option)
            <div class="rounded-lg border border-outline-variant bg-surface p-4 shadow-sm">
                <p class="line-clamp-2 text-label-md text-on-surface-variant">{{ $option }}</p>
                <p class="mt-2 font-display text-headline-md tabular-nums text-secondary">{{ $industryCounts[$option] ?? 0 }}</p>
            </div>
        @endforeach
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.mitra-industri.index') }}" class="mt-6 rounded-lg border border-outline-variant bg-surface p-4 shadow-sm lg:p-5">
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-6">
                <label for="partner-search" class="field-label">Cari Mitra Industri</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-outline"><i data-lucide="search" class="h-4 w-4" aria-hidden="true"></i></span>
                    <input id="partner-search" type="search" name="q" value="{{ $search }}" placeholder="Nama perusahaan, industri, atau lokasi..." class="field-input pl-10">
                </div>
            </div>
            <div class="lg:col-span-3">
                <label for="partner-industry" class="field-label">Kategori Industri</label>
                <select id="partner-industry" name="kategori" class="field-input">
                    <option value="">Semua Kategori</option>
                    @foreach ($industries as $option)
                        <option value="{{ $option }}" @selected($industry === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-3 lg:col-span-3">
                <button type="submit" class="btn-primary flex-1">
                    <i data-lucide="filter" class="h-4 w-4" aria-hidden="true"></i>
                    Terapkan
                </button>
                @if ($search !== '' || $industry !== '')
                    <a href="{{ route('admin.mitra-industri.index') }}" class="btn-secondary px-3.5" title="Reset filter" aria-label="Reset filter">
                        <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>

    <div class="mt-6 overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-outline-variant px-5 py-4">
            <h2 class="font-headline text-title-lg text-secondary">Direktori Mitra Industri</h2>
            <p class="text-body-sm text-on-surface-variant">Menampilkan {{ $partners->firstItem() ?? 0 }}&ndash;{{ $partners->lastItem() ?? 0 }} dari {{ $partners->total() }} mitra</p>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table min-w-[900px]">
                <thead>
                    <tr>
                        <th>Perusahaan</th>
                        <th>Kategori Industri</th>
                        <th>Lokasi</th>
                        <th>Mitra Sejak</th>
                        <th>Lowongan</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($partners as $partner)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-md border border-outline-variant bg-surface">
                                        @if ($partner->logoUrl())
                                            <img src="{{ $partner->logoUrl() }}" alt="Logo {{ $partner->name }}" class="h-full w-full object-contain" loading="lazy">
                                        @else
                                            <span class="font-headline text-title-md font-bold text-primary" aria-hidden="true">{{ $partner->initials() }}</span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-title-sm text-secondary">{{ $partner->name }}</p>
                                        @if ($partner->website)
                                            <a href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer" class="mt-0.5 inline-flex items-center gap-1 text-body-sm text-primary hover:underline">
                                                <i data-lucide="globe" class="h-3 w-3" aria-hidden="true"></i>
                                                {{ $partner->websiteHost() }}
                                            </a>
                                        @else
                                            <p class="mt-0.5 text-body-sm text-on-surface-variant">Tanpa situs web</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap">
                                <span class="rounded-full bg-primary-container px-2.5 py-1 text-label-sm text-primary">{{ $partner->industry }}</span>
                            </td>
                            <td class="whitespace-nowrap">{{ $partner->location }}</td>
                            <td class="whitespace-nowrap tabular-nums">{{ $partner->partnership_year ?? '-' }}</td>
                            <td class="whitespace-nowrap tabular-nums">{{ $partner->internships_count }}</td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.mitra-industri.edit', $partner) }}" class="inline-flex items-center gap-1.5 rounded-md border border-outline-variant px-3 py-1.5 text-label-md text-secondary transition-colors hover:border-primary hover:text-primary">
                                        <i data-lucide="pencil" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                        Edit
                                    </a>
                                    @if ($partner->internships_count > 0)
                                        <span class="inline-flex cursor-not-allowed items-center gap-1.5 rounded-md border border-outline-variant px-3 py-1.5 text-label-md text-on-surface-variant/60" title="Tidak dapat dihapus karena masih memiliki {{ $partner->internships_count }} lowongan magang" aria-disabled="true">
                                            <i data-lucide="lock" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                            Terkunci
                                        </span>
                                    @else
                                        @include('partials.admin.delete-dialog', [
                                            'action' => route('admin.mitra-industri.destroy', $partner),
                                            'title' => $partner->name,
                                        ])
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center">
                                <i data-lucide="search-x" class="mx-auto h-8 w-8 text-outline" aria-hidden="true"></i>
                                <p class="mt-3 text-title-md text-secondary">Mitra industri tidak ditemukan</p>
                                <p class="mt-1 text-body-md text-on-surface-variant">Ubah kata kunci pencarian atau tambahkan mitra industri baru.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $partners->links() }}</div>
@endsection
