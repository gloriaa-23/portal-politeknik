@extends('layouts.app')

@section('title', $news->title . ' — Berita Portal Politeknik Cipta Teknologi')
@section('meta_description', \Illuminate\Support\Str::limit((string) $news->excerpt, 155))

@section('content')
    @include('partials.page-header', [
        'items' => ['Berita' => route('news.index'), 'Detail Berita' => null],
        'eyebrow' => 'Berita Kampus',
        'title' => 'Detail Berita',
    ])

    <section class="bg-background py-8 lg:py-12">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-lg">
            <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 text-label-md text-on-surface-variant transition-colors hover:text-primary">
                <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i>
                <span>Kembali ke Daftar Berita</span>
            </a>

            <div class="mt-6 grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-gutter-xl">
                <article class="lg:col-span-8">
                    <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm lg:p-8">
                        <div class="flex flex-wrap items-center gap-3 text-body-sm">
                            <span class="rounded bg-primary-container px-2.5 py-1 text-label-sm text-primary">{{ $news->category }}</span>
                            <span class="flex items-center gap-1.5 text-on-surface-variant">
                                <i data-lucide="calendar" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                {{ $news->published_at->translatedFormat('d F Y') }}
                            </span>
                            <span class="flex items-center gap-1.5 text-on-surface-variant">
                                <i data-lucide="user" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                {{ $news->author ?? 'Humas Kampus' }}
                            </span>
                        </div>

                        <h1 class="mt-4 font-headline text-headline-sm text-secondary lg:text-headline-md">{{ $news->title }}</h1>

                        @if ($news->excerpt)
                            <p class="mt-3 text-body-lg font-medium text-on-surface">{{ $news->excerpt }}</p>
                        @endif

                        <figure class="mt-6">
                            <img src="{{ $news->imageUrl() ?? asset('storage/seed/news-campus.png') }}" alt="{{ $news->title }}" class="h-60 w-full rounded-md object-cover lg:h-96">
                            <figcaption class="mt-2 text-body-sm text-on-surface-variant">{{ $news->title }} &mdash; Dokumentasi {{ $news->author ?? 'Humas Kampus' }}.</figcaption>
                        </figure>

                        <div class="mt-8 space-y-5">
                            @include('partials.article', ['blocks' => $news->paragraphs()])
                        </div>
                    </div>
                </article>

                <aside class="space-y-6 lg:col-span-4">
                    <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
                        <h2 class="font-headline text-title-lg text-secondary">Informasi Publikasi</h2>
                        <dl class="mt-4 space-y-3 text-body-md">
                            <div class="flex items-start justify-between gap-3 border-b border-outline-variant pb-3">
                                <dt class="text-on-surface-variant">Kategori</dt>
                                <dd class="text-right text-title-sm text-secondary">{{ $news->category }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-3 border-b border-outline-variant pb-3">
                                <dt class="text-on-surface-variant">Tanggal Terbit</dt>
                                <dd class="text-right text-title-sm text-secondary">{{ $news->published_at->translatedFormat('d F Y') }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-3 border-b border-outline-variant pb-3">
                                <dt class="text-on-surface-variant">Unit Penerbit</dt>
                                <dd class="text-right text-title-sm text-secondary">{{ $news->author ?? 'Humas & Kemitraan' }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-3">
                                <dt class="text-on-surface-variant">Tautan Terkait</dt>
                                <dd class="text-right">
                                    <a href="{{ route('partners.index') }}" class="text-label-md text-primary hover:underline">Direktori Mitra Industri</a>
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="font-headline text-title-lg text-secondary">Pengumuman Terbaru</h2>
                            <a href="{{ route('announcements.index') }}" class="text-label-md text-primary hover:underline">Lihat Semua</a>
                        </div>
                        <ul class="mt-3 divide-y divide-outline-variant">
                            @forelse ($latestAnnouncements as $announcement)
                                <li class="py-3 first:pt-0 last:pb-0">
                                    <a href="{{ route('announcements.index', ['pengumuman' => $announcement->slug]) }}" class="group block">
                                        <p class="text-body-sm text-on-surface-variant">{{ $announcement->published_at->translatedFormat('d F Y') }} &bull; {{ $announcement->category }}</p>
                                        <p class="mt-1 text-title-sm text-secondary group-hover:text-primary">{{ $announcement->title }}</p>
                                    </a>
                                </li>
                            @empty
                                <li class="py-3 text-body-md text-on-surface-variant">Belum ada pengumuman.</li>
                            @endforelse
                        </ul>
                    </div>
                </aside>
            </div>

            @if ($related->count() > 0)
                <div class="mt-12 border-t border-outline-variant pt-8">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <p class="text-label-md uppercase tracking-wider text-primary">Baca Juga</p>
                            <h2 class="mt-1.5 font-headline text-headline-sm text-secondary">Berita Terkait</h2>
                        </div>
                        <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1.5 text-label-lg text-primary hover:underline">
                            Lihat Semua Berita
                            <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-3">
                        @foreach ($related as $item)
                            <article class="overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-sm">
                                <img src="{{ $item->imageUrl() ?? asset('storage/seed/news-campus.png') }}" alt="{{ $item->title }}" class="h-40 w-full object-cover" loading="lazy">
                                <div class="p-5">
                                    <div class="flex flex-wrap items-center gap-2.5 text-body-sm">
                                        <span class="rounded bg-primary-container px-2.5 py-1 text-label-sm text-primary">{{ $item->category }}</span>
                                        <span class="text-on-surface-variant">{{ $item->published_at->translatedFormat('d F Y') }}</span>
                                    </div>
                                    <h3 class="mt-2.5 font-headline text-title-md text-secondary">
                                        <a href="{{ route('news.show', $item) }}" class="transition-colors hover:text-primary">{{ $item->title }}</a>
                                    </h3>
                                    <a href="{{ route('news.show', $item) }}" class="mt-3 inline-flex items-center gap-1.5 text-label-md text-primary hover:underline">
                                        Baca Selengkapnya
                                        <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
