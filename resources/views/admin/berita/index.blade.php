@extends('layouts.admin')

@section('title', 'Berita')
@section('page-title', 'Berita')

@section('content')
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-label-md uppercase tracking-wider text-primary">Manajemen Konten</p>
            <h1 class="mt-1.5 font-headline text-headline-sm text-secondary lg:text-headline-md">Berita Kampus</h1>
            <p class="mt-2 max-w-2xl text-body-md text-on-surface-variant">Kelola berita, liputan kegiatan, dan prestasi kampus yang ditampilkan pada portal publik.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('news.index') }}" target="_blank" rel="noopener" class="btn-secondary">
                <i data-lucide="external-link" class="h-4 w-4" aria-hidden="true"></i>
                Lihat Halaman Publik
            </a>
            <a href="{{ route('admin.berita.create') }}" class="btn-primary">
                <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                Tambah Berita
            </a>
        </div>
    </div>

    @if ($showForm && $editing)
        <section class="mt-6 rounded-lg border border-primary/30 bg-surface p-5 shadow-sm lg:p-6">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3 border-b border-outline-variant pb-4">
                <div>
                    <p class="text-label-md uppercase tracking-wider text-primary">{{ $editing->exists ? 'Mode Edit' : 'Data Baru' }}</p>
                    <h2 class="mt-1 font-headline text-title-lg text-secondary">
                        {{ $editing->exists ? 'Edit Berita: '.$editing->title : 'Tambah Berita Baru' }}
                    </h2>
                </div>
                <a href="{{ route('admin.berita.index') }}" class="inline-flex items-center gap-1.5 text-label-md text-on-surface-variant hover:text-primary">
                    <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                    Tutup Formulir
                </a>
            </div>
            @include('admin.berita._form', [
                'newsItem' => $editing,
                'categories' => $categories,
                'submitLabel' => $editing->exists ? 'Simpan Perubahan' : 'Simpan Berita',
            ])
        </section>
    @endif

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.berita.index') }}" class="mt-6 rounded-lg border border-outline-variant bg-surface p-4 shadow-sm lg:p-5">
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-6">
                <label for="news-search" class="field-label">Cari Berita</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-outline"><i data-lucide="search" class="h-4 w-4" aria-hidden="true"></i></span>
                    <input id="news-search" type="search" name="q" value="{{ $search }}" placeholder="Judul, ringkasan, atau isi berita..." class="field-input pl-10">
                </div>
            </div>
            <div class="lg:col-span-3">
                <label for="news-category" class="field-label">Kategori</label>
                <select id="news-category" name="kategori" class="field-input">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $option)
                        <option value="{{ $option }}" @selected($category === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-3 lg:col-span-3">
                <button type="submit" class="btn-primary flex-1">
                    <i data-lucide="filter" class="h-4 w-4" aria-hidden="true"></i>
                    Terapkan
                </button>
                @if ($search !== '' || $category !== '')
                    <a href="{{ route('admin.berita.index') }}" class="btn-secondary px-3.5" title="Reset filter" aria-label="Reset filter">
                        <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>

    <div class="mt-6 overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-outline-variant px-5 py-4">
            <h2 class="font-headline text-title-lg text-secondary">Daftar Berita</h2>
            <p class="text-body-sm text-on-surface-variant">Menampilkan {{ $newsList->firstItem() ?? 0 }}&ndash;{{ $newsList->lastItem() ?? 0 }} dari {{ $newsList->total() }} berita</p>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table min-w-[860px]">
                <thead>
                    <tr>
                        <th>Berita</th>
                        <th>Kategori</th>
                        <th>Tanggal Terbit</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($newsList as $item)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-16 shrink-0 overflow-hidden rounded-md border border-outline-variant bg-background">
                                        @if ($item->imageUrl())
                                            <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" class="h-full w-full object-cover" loading="lazy">
                                        @else
                                            <span class="flex h-full w-full items-center justify-center text-outline"><i data-lucide="newspaper" class="h-4 w-4" aria-hidden="true"></i></span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="line-clamp-2 max-w-md text-title-sm text-secondary">{{ $item->title }}</p>
                                        <p class="mt-0.5 text-body-sm text-on-surface-variant">{{ $item->author ?? 'Humas Kampus' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap">{{ $item->category }}</td>
                            <td class="whitespace-nowrap tabular-nums">{{ $item->published_at?->translatedFormat('d M Y') }}</td>
                            <td class="whitespace-nowrap">
                                @if ($item->status === 'Terbit')
                                    <span class="badge-open"><span class="h-1.5 w-1.5 rounded-full bg-success" aria-hidden="true"></span>Terbit</span>
                                @else
                                    <span class="rounded-full bg-outline-variant px-2.5 py-1 text-label-sm text-on-surface-variant">Draft</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.berita.edit', $item) }}" class="inline-flex items-center gap-1.5 rounded-md border border-outline-variant px-3 py-1.5 text-label-md text-secondary transition-colors hover:border-primary hover:text-primary">
                                        <i data-lucide="pencil" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                        Edit
                                    </a>
                                    @include('partials.admin.delete-dialog', [
                                        'action' => route('admin.berita.destroy', $item),
                                        'title' => $item->title,
                                    ])
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center">
                                <i data-lucide="search-x" class="mx-auto h-8 w-8 text-outline" aria-hidden="true"></i>
                                <p class="mt-3 text-title-md text-secondary">Data berita tidak ditemukan</p>
                                <p class="mt-1 text-body-md text-on-surface-variant">Ubah kata kunci pencarian atau tambahkan berita baru.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $newsList->links() }}</div>
@endsection
