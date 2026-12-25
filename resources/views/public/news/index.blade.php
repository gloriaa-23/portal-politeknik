@extends('layouts.app')

@section('title', 'Berita — Portal Politeknik Cipta Teknologi')
@section('meta_description', 'Berita kampus terkini Politeknik Cipta Teknologi: kemitraan industri, akademik, prestasi mahasiswa, dan kegiatan kampus.')

@section('content')
    @include('partials.page-header', [
        'items' => ['Berita' => null],
        'eyebrow' => 'Kabar Kampus',
        'title' => 'Berita Kampus',
        'description' => 'Liputan terkini mengenai kegiatan akademik, penandatanganan kemitraan industri, prestasi mahasiswa, serta inovasi riset terapan di Politeknik Cipta Teknologi.',
    ])

    <section class="bg-background py-8 lg:py-12">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-lg">
            @php($hasFilter = $search !== '' || $category !== '')

            {{-- Berita Utama (hanya tampil saat tidak ada filter) --}}
            @if ($featured && ! $hasFilter)
                <div class="mb-8">
                    <p class="text-label-md uppercase tracking-wider text-primary">Berita Utama &bull; Sorotan Redaksi</p>
                    <article class="mt-4 grid grid-cols-1 overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-sm lg:grid-cols-12">
                        <div class="lg:col-span-6">
                            <img src="{{ $featured->imageUrl() ?? asset('storage/seed/news-mou.png') }}" alt="{{ $featured->title }}" class="h-60 w-full object-cover lg:h-full">
                        </div>
                        <div class="flex flex-col justify-center p-5 lg:col-span-6 lg:p-8">
                            <div class="flex flex-wrap items-center gap-3 text-body-sm">
                                <span class="rounded bg-primary-container px-2.5 py-1 text-label-sm text-primary">{{ $featured->category }}</span>
                                <span class="flex items-center gap-1.5 text-on-surface-variant">
                                    <i data-lucide="calendar" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    {{ $featured->published_at->translatedFormat('d F Y') }}
                                </span>
                            </div>
                            <h2 class="mt-3 font-headline text-headline-sm text-secondary lg:text-headline-md">
                                <a href="{{ route('news.show', $featured) }}" class="transition-colors hover:text-primary">{{ $featured->title }}</a>
                            </h2>
                            <p class="mt-3 text-body-md text-on-surface-variant lg:text-body-lg">{{ $featured->excerpt }}</p>
                            <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                                @if ($featured->author)
                                    <span class="text-body-sm text-on-surface-variant">Oleh: {{ $featured->author }}</span>
                                @endif
                                <a href="{{ route('news.show', $featured) }}" class="inline-flex items-center gap-1.5 text-label-lg text-primary hover:underline">
                                    Baca Selengkapnya
                                    <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @endif

            {{-- Filter --}}
            <form method="GET" action="{{ route('news.index') }}" class="rounded-lg border border-outline-variant bg-surface p-4 lg:p-5">
                <div class="grid grid-cols-1 gap-4 lg:grid-cols-12 lg:items-end">
                    <div class="lg:col-span-5">
                        <label for="news-search" class="field-label">Cari Berita</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-outline">
                                <i data-lucide="search" class="h-4 w-4" aria-hidden="true"></i>
                            </span>
                            <input id="news-search" type="search" name="q" value="{{ $search }}" placeholder="Judul atau isi berita..." class="field-input pl-10">
                        </div>
                    </div>
                    <div class="lg:col-span-4">
                        <label for="news-category" class="field-label">Kategori Berita</label>
                        <select id="news-category" name="kategori" class="field-input">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $item)
                                <option value="{{ $item }}" @selected($category === $item)>{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-3 lg:col-span-3">
                        <button type="submit" class="btn-primary flex-1">Terapkan</button>
                        @if ($hasFilter)
                            <a href="{{ route('news.index') }}" class="btn-secondary px-3.5" title="Reset filter" aria-label="Reset filter">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            {{-- Arsip Berita --}}
            <div class="mt-8 flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-headline text-headline-sm text-secondary">Arsip Berita Terkini</h2>
                <p class="text-body-md text-on-surface-variant">
                    @if ($hasFilter)
                        Menampilkan {{ $news->total() }} berita sesuai filter
                    @else
                        Menampilkan {{ $news->total() + ($featured ? 1 : 0) }} berita terbit
                    @endif
                </p>
            </div>

            @if ($news->count() > 0)
                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($news as $item)
                        <article class="flex flex-col overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-sm">
                            <img src="{{ $item->imageUrl() ?? asset('storage/seed/news-campus.png') }}" alt="{{ $item->title }}" class="h-44 w-full object-cover" loading="lazy">
                            <div class="flex flex-1 flex-col p-5">
                                <div class="flex flex-wrap items-center gap-2.5 text-body-sm">
                                    <span class="rounded bg-primary-container px-2.5 py-1 text-label-sm text-primary">{{ $item->category }}</span>
                                    <span class="text-on-surface-variant">{{ $item->published_at->translatedFormat('d F Y') }}</span>
                                </div>
                                <h3 class="mt-2.5 font-headline text-title-lg text-secondary">
                                    <a href="{{ route('news.show', $item) }}" class="transition-colors hover:text-primary">{{ $item->title }}</a>
                                </h3>
                                <p class="mt-2 flex-1 text-body-md text-on-surface-variant">{{ $item->excerpt }}</p>
                                <div class="mt-4 flex items-center justify-between gap-3 border-t border-outline-variant pt-4">
                                    <span class="text-body-sm text-on-surface-variant">{{ $item->author ?? 'Humas Kampus' }}</span>
                                    <a href="{{ route('news.show', $item) }}" class="inline-flex items-center gap-1.5 text-label-md text-primary hover:underline">
                                        Baca Selengkapnya
                                        <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $news->links() }}
                </div>
            @else
                <div class="mt-5 rounded-lg border border-dashed border-outline-variant bg-surface px-6 py-12 text-center">
                    <i data-lucide="search-x" class="mx-auto h-10 w-10 text-outline" aria-hidden="true"></i>
                    <h2 class="mt-4 font-headline text-title-lg text-secondary">Berita Tidak Ditemukan</h2>
                    <p class="mx-auto mt-2 max-w-lg text-body-md text-on-surface-variant">Belum ada berita yang sesuai dengan kata kunci atau kategori yang Anda pilih.</p>
                    <a href="{{ route('news.index') }}" class="btn-primary mt-5">
                        <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                        Reset Pencarian
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
