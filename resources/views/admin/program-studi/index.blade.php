@extends('layouts.admin')

@section('title', 'Program Studi')
@section('page-title', 'Program Studi')

@section('content')
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-label-md uppercase tracking-wider text-primary">Manajemen Akademik</p>
            <h1 class="mt-1.5 font-headline text-headline-sm text-secondary lg:text-headline-md">Program Studi</h1>
            <p class="mt-2 max-w-2xl text-body-md text-on-surface-variant">Kelola data program studi Diploma III (D3) dan Sarjana Terapan (D4) yang ditampilkan pada portal publik.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('study-programs.index') }}" target="_blank" rel="noopener" class="btn-secondary">
                <i data-lucide="external-link" class="h-4 w-4" aria-hidden="true"></i>
                Lihat Halaman Publik
            </a>
            <a href="{{ route('admin.program-studi.create') }}" class="btn-primary">
                <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                Tambah Program Studi
            </a>
        </div>
    </div>

    @if ($showForm && $editing)
        <section class="mt-6 rounded-lg border border-primary/30 bg-surface p-5 shadow-sm lg:p-6">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3 border-b border-outline-variant pb-4">
                <div>
                    <p class="text-label-md uppercase tracking-wider text-primary">{{ $editing->exists ? 'Mode Edit' : 'Data Baru' }}</p>
                    <h2 class="mt-1 font-headline text-title-lg text-secondary">
                        {{ $editing->exists ? 'Edit Program Studi: '.$editing->name : 'Tambah Program Studi Baru' }}
                    </h2>
                </div>
                <a href="{{ route('admin.program-studi.index') }}" class="inline-flex items-center gap-1.5 text-label-md text-on-surface-variant hover:text-primary">
                    <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                    Tutup Formulir
                </a>
            </div>
            @include('admin.program-studi._form', [
                'program' => $editing,
                'submitLabel' => $editing->exists ? 'Simpan Perubahan' : 'Simpan Program Studi',
            ])
        </section>
    @endif

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.program-studi.index') }}" class="mt-6 rounded-lg border border-outline-variant bg-surface p-4 shadow-sm lg:p-5">
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-6">
                <label for="program-search" class="field-label">Cari Program Studi</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-outline"><i data-lucide="search" class="h-4 w-4" aria-hidden="true"></i></span>
                    <input id="program-search" type="search" name="q" value="{{ $search }}" placeholder="Nama program studi..." class="field-input pl-10">
                </div>
            </div>
            <div class="lg:col-span-3">
                <label for="program-degree" class="field-label">Jenjang</label>
                <select id="program-degree" name="jenjang" class="field-input">
                    <option value="">Semua Jenjang</option>
                    <option value="D3" @selected($degree === 'D3')>Diploma III (D3)</option>
                    <option value="D4" @selected($degree === 'D4')>Sarjana Terapan (D4)</option>
                </select>
            </div>
            <div class="flex gap-3 lg:col-span-3">
                <button type="submit" class="btn-primary flex-1">
                    <i data-lucide="filter" class="h-4 w-4" aria-hidden="true"></i>
                    Terapkan
                </button>
                @if ($search !== '' || $degree !== '')
                    <a href="{{ route('admin.program-studi.index') }}" class="btn-secondary px-3.5" title="Reset filter" aria-label="Reset filter">
                        <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>

    <div class="mt-6 overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-outline-variant px-5 py-4">
            <h2 class="font-headline text-title-lg text-secondary">Daftar Program Studi</h2>
            <p class="text-body-sm text-on-surface-variant">Menampilkan {{ $programs->firstItem() ?? 0 }}&ndash;{{ $programs->lastItem() ?? 0 }} dari {{ $programs->total() }} program studi</p>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table min-w-[820px]">
                <thead>
                    <tr>
                        <th>Program Studi</th>
                        <th>Jenjang</th>
                        <th>Akreditasi</th>
                        <th>Durasi</th>
                        <th>Urutan</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($programs as $item)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-16 shrink-0 overflow-hidden rounded-md border border-outline-variant bg-background">
                                        @if ($item->imageUrl())
                                            <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}" class="h-full w-full object-cover" loading="lazy">
                                        @else
                                            <span class="flex h-full w-full items-center justify-center text-outline"><i data-lucide="graduation-cap" class="h-4 w-4" aria-hidden="true"></i></span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-title-sm text-secondary">{{ $item->name }}</p>
                                        <p class="mt-0.5 line-clamp-1 max-w-md text-body-sm text-on-surface-variant">{{ $item->short_description }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap">{{ $item->degreeLabel() }}</td>
                            <td class="whitespace-nowrap">{{ $item->accreditation ?? '-' }}</td>
                            <td class="whitespace-nowrap">{{ $item->durationLabel() }}</td>
                            <td class="whitespace-nowrap tabular-nums">{{ $item->sort_order }}</td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.program-studi.edit', $item) }}" class="inline-flex items-center gap-1.5 rounded-md border border-outline-variant px-3 py-1.5 text-label-md text-secondary transition-colors hover:border-primary hover:text-primary">
                                        <i data-lucide="pencil" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                        Edit
                                    </a>
                                    @include('partials.admin.delete-dialog', [
                                        'action' => route('admin.program-studi.destroy', $item),
                                        'title' => $item->name,
                                    ])
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center">
                                <i data-lucide="search-x" class="mx-auto h-8 w-8 text-outline" aria-hidden="true"></i>
                                <p class="mt-3 text-title-md text-secondary">Data program studi tidak ditemukan</p>
                                <p class="mt-1 text-body-md text-on-surface-variant">Ubah kata kunci pencarian atau tambahkan program studi baru.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $programs->links() }}</div>
@endsection
