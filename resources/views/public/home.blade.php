@extends('layouts.app')

@section('title', 'Portal Politeknik Cipta Teknologi')
@section('meta_description', 'Portal resmi Politeknik Cipta Teknologi: program studi vokasi D3 & D4, kemitraan industri, lowongan magang, berita, dan pengumuman resmi.')

@section('content')
    @php
        $d3Programs = $studyPrograms->where('degree_level', 'D3')->take(4);
        $d4Programs = $studyPrograms->where('degree_level', 'D4')->take(1);
        $featuredNews = $news->first();
        $secondaryNews = $news->slice(1, 2);
        $heroImage = asset('storage/seed/hero-campus.png');
    @endphp

    {{-- Hero --}}
    <section class="border-b border-outline-variant bg-surface">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-8 px-gutter-md py-10 lg:grid-cols-12 lg:gap-gutter-xl lg:px-gutter-lg lg:py-section">
            <div class="flex flex-col gap-5 lg:col-span-5 lg:gap-gutter-lg">
                <div class="inline-flex items-center gap-2 self-start rounded bg-primary-container px-3 py-1 text-label-md text-on-primary-container">
                    <i data-lucide="award" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                    <span>Terakreditasi {{ $profile->accreditation ?? 'Unggul' }} BAN-PT</span>
                </div>
                <h1 class="font-display text-display-lg-mobile text-secondary text-balance lg:text-display-lg">
                    Membangun Generasi Kompeten dan Siap Industri
                </h1>
                <p class="text-body-lg text-on-surface-variant">
                    {{ $profile->institution_name ?? 'Politeknik Cipta Teknologi' }} menyelenggarakan pendidikan tinggi vokasi berbasis praktik terapan, sertifikasi kompetensi nasional, serta kemitraan magang langsung bersama perusahaan industri terkemuka di Indonesia.
                </p>
                <div class="flex flex-wrap items-center gap-3 pt-1 lg:gap-gutter-md">
                    <a href="{{ route('internships.index') }}" class="btn-primary px-6 py-3">
                        Jelajahi Lowongan Magang
                        <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('study-programs.index') }}" class="btn-secondary px-6 py-3">
                        Lihat Program Studi
                    </a>
                </div>
            </div>
            <div class="lg:col-span-7">
                <div class="overflow-hidden rounded-lg border border-outline-variant bg-surface-variant shadow-sm">
                    <img src="{{ $heroImage }}" alt="Gedung utama kampus Politeknik Cipta Teknologi dengan mahasiswa beraktivitas di pelataran kampus" class="h-64 w-full object-cover sm:h-80 lg:h-96">
                </div>
            </div>
        </div>

        {{-- Statistik Institusi --}}
        <div class="bg-secondary text-on-secondary">
            <div class="mx-auto grid max-w-7xl grid-cols-2 gap-6 px-gutter-md py-6 lg:grid-cols-4 lg:gap-gutter-lg lg:px-gutter-lg lg:py-gutter-lg">
                <div class="flex flex-col gap-1 border-outline pr-gutter-md lg:border-r">
                    <span class="font-display text-headline-lg tabular-nums text-on-secondary">{{ $stats['study_programs'] }}</span>
                    <span class="text-body-sm text-secondary-container lg:text-body-md">Program Studi Vokasi D3 &amp; D4</span>
                </div>
                <div class="flex flex-col gap-1 border-outline pr-gutter-md lg:border-r">
                    <span class="font-display text-headline-lg tabular-nums text-on-secondary">{{ $stats['partners'] }}+</span>
                    <span class="text-body-sm text-secondary-container lg:text-body-md">Perusahaan Mitra Industri Aktif</span>
                </div>
                <div class="flex flex-col gap-1 border-outline pr-gutter-md lg:border-r">
                    <span class="font-display text-headline-lg tabular-nums text-on-secondary">{{ $stats['internships'] }}+</span>
                    <span class="text-body-sm text-secondary-container lg:text-body-md">Lowongan Magang Terverifikasi</span>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="font-display text-headline-lg tabular-nums text-on-secondary">94%</span>
                    <span class="text-body-sm text-secondary-container lg:text-body-md">Lulusan Terserap di Dunia Kerja</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Sambutan Direktur --}}
    @if ($director)
        <section class="border-b border-outline-variant bg-background py-10 lg:py-section">
            <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-8 px-gutter-md lg:grid-cols-12 lg:gap-gutter-xl lg:px-gutter-lg">
                <div class="mx-auto w-full max-w-sm lg:col-span-4 lg:max-w-none">
                    <div class="rounded-lg border border-outline-variant bg-surface p-gutter-md shadow-sm">
                        <img src="{{ $director->photoUrl() ?? asset('storage/seed/director.png') }}"
                             alt="{{ $director->name }}, {{ $director->position }}"
                             class="h-72 w-full rounded object-cover object-top lg:h-80">
                        <div class="pt-4">
                            <h2 class="font-headline text-title-md text-secondary">{{ $director->name }}</h2>
                            <p class="mt-0.5 text-body-sm text-on-surface-variant">{{ $director->position }}</p>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-8">
                    <p class="text-label-md uppercase tracking-wider text-primary">Sambutan Direktur</p>
                    <h2 class="mt-2 font-headline text-headline-md text-secondary lg:text-headline-lg">{{ $director->greeting_title }}</h2>
                    <div class="mt-5 space-y-4">
                        @foreach ($director->greetingParagraphs() as $paragraph)
                            <p class="text-body-lg text-on-surface-variant">{{ $paragraph }}</p>
                        @endforeach
                    </div>
                    <a href="{{ route('profile') }}" class="mt-4 inline-flex items-center gap-1.5 text-label-lg text-primary hover:underline">
                        Pelajari Profil Lengkap Institusi
                        <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- Visi & Misi --}}
    <section class="border-b border-outline-variant bg-surface py-10 lg:py-section">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-lg">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-label-md uppercase tracking-wider text-primary">Arah Institusi</p>
                <h2 class="mt-2 font-headline text-headline-md text-secondary lg:text-headline-lg">Visi dan Misi {{ $profile->institution_name ?? 'Politeknik Cipta Teknologi' }}</h2>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-gutter-lg">
                <div class="flex flex-col justify-between rounded-lg bg-secondary p-6 text-on-secondary lg:col-span-5 lg:p-8">
                    <div>
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-md bg-white/10 text-white">
                            <i data-lucide="compass" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="mt-5 font-headline text-title-lg text-white">Visi Institusi</h3>
                        <p class="mt-3 text-body-lg text-secondary-container">
                            &ldquo;{{ $vision ?? 'Menjadi politeknik unggulan bertaraf nasional yang menghasilkan sumber daya manusia vokasi berdaya saing tinggi, berintegritas, dan adaptif terhadap transformasi teknologi industri.' }}&rdquo;
                        </p>
                    </div>
                    <p class="mt-6 flex items-center gap-2 text-label-md text-white/80">
                        <i data-lucide="shield-check" class="h-4 w-4" aria-hidden="true"></i>
                        Kompeten &bull; Berintegritas &bull; Siap Industri
                    </p>
                </div>

                <div class="rounded-lg border border-outline-variant bg-surface p-6 shadow-sm lg:col-span-7 lg:p-8">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-md bg-primary-container text-primary">
                            <i data-lucide="target" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="font-headline text-title-lg text-secondary">Misi Institusi</h3>
                    </div>
                    <ol class="mt-5 space-y-4">
                        @foreach ($missions as $mission)
                            <li class="flex items-start gap-3">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary text-label-sm text-on-primary">{{ $loop->iteration }}</span>
                                <span class="text-body-md text-on-surface-variant lg:text-body-lg">{{ $mission }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>

    {{-- Program Studi Unggulan --}}
    <section class="border-b border-outline-variant bg-background py-10 lg:py-section">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-lg">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-label-md uppercase tracking-wider text-primary">Pendidikan Vokasi</p>
                    <h2 class="mt-1.5 font-headline text-headline-md text-secondary lg:text-headline-lg">Program Studi Unggulan</h2>
                </div>
                <a href="{{ route('study-programs.index') }}" class="inline-flex items-center gap-1.5 text-label-lg text-primary hover:underline">
                    Semua Program Studi
                    <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($d3Programs as $program)
                    <article class="flex flex-col overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-sm">
                        <img src="{{ $program->imageUrl() ?? asset('storage/seed/lab-rpl.png') }}" alt="{{ $program->name }}" class="h-36 w-full object-cover" loading="lazy">
                        <div class="flex flex-1 flex-col p-5">
                            <p class="text-label-sm uppercase tracking-wide text-primary">{{ $program->degreeLabel() }}</p>
                            <h3 class="mt-1 font-headline text-title-lg text-secondary">{{ $program->name }}</h3>
                            <p class="mt-1 text-body-sm text-on-surface-variant">Akreditasi {{ $program->accreditation ?? 'Unggul' }} &bull; {{ $program->durationLabel() }}</p>
                            <p class="mt-3 flex-1 text-body-md text-on-surface-variant">{{ $program->short_description }}</p>
                            @if ($program->degree_title)
                                <p class="mt-4 text-label-md text-on-surface">Gelar: {{ $program->degree_title }}</p>
                            @endif
                            <a href="{{ route('study-programs.show', $program) }}" class="mt-4 inline-flex items-center gap-1.5 text-label-lg text-primary hover:underline">
                                Lihat Detail
                                <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @foreach ($d4Programs as $program)
                <article class="mt-5 grid grid-cols-1 overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-sm lg:grid-cols-12">
                    <div class="lg:col-span-4">
                        <img src="{{ $program->imageUrl() ?? asset('storage/seed/prodi-trpl.png') }}" alt="{{ $program->name }}" class="h-52 w-full object-cover lg:h-full" loading="lazy">
                    </div>
                    <div class="flex flex-col justify-center p-6 lg:col-span-8 lg:p-8">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded bg-primary px-2.5 py-1 text-label-sm text-on-primary">{{ $program->degreeShortLabel() }}</span>
                            <span class="text-body-sm text-on-surface-variant">Akreditasi {{ $program->accreditation ?? 'Unggul' }} &bull; {{ $program->durationLabel() }}</span>
                            @if ($program->internship_scheme)
                                <span class="text-body-sm text-on-surface-variant">&bull; Program Magang Industri {{ $program->internship_scheme }}</span>
                            @endif
                        </div>
                        <h3 class="mt-3 font-headline text-headline-sm text-secondary">{{ $program->name }}</h3>
                        <p class="mt-2 max-w-3xl text-body-md text-on-surface-variant lg:text-body-lg">{{ $program->short_description }}</p>
                        <div class="mt-5 flex flex-wrap items-center gap-5">
                            @if ($program->degree_title)
                                <span class="text-label-md text-on-surface">Gelar: {{ $program->degree_title }}</span>
                            @endif
                            <a href="{{ route('study-programs.show', $program) }}" class="inline-flex items-center gap-1.5 text-label-lg text-primary hover:underline">
                                Lihat Detail
                                <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Mitra Industri --}}
    <section class="border-b border-outline-variant bg-surface py-10 lg:py-section">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-lg">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-label-md uppercase tracking-wider text-primary">Jejaring Kemitraan</p>
                    <h2 class="mt-1.5 font-headline text-headline-md text-secondary lg:text-headline-lg">Mitra Industri Strategis</h2>
                    <p class="mt-2 max-w-2xl text-body-md text-on-surface-variant">Kolaborasi kurikulum, penyediaan dosen praktisi, dan penyaluran magang mahasiswa.</p>
                </div>
                <a href="{{ route('partners.index') }}" class="inline-flex items-center gap-1.5 text-label-lg text-primary hover:underline">
                    Lihat Direktori Mitra
                    <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($partners as $partner)
                    <article class="flex flex-col rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-md border border-outline-variant bg-surface">
                                @include('partials.partner-logo', ['partner' => $partner])
                            </div>
                            <div class="min-w-0">
                                <h3 class="truncate font-headline text-title-md text-secondary">{{ $partner->name }}</h3>
                                <p class="flex items-center gap-1 text-body-sm text-on-surface-variant">
                                    <i data-lucide="map-pin" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    {{ $partner->location }}
                                </p>
                            </div>
                        </div>
                        <span class="mt-4 inline-flex self-start rounded-full bg-primary-container px-2.5 py-1 text-label-sm text-primary">{{ $partner->industry }}</span>
                        <p class="mt-3 flex-1 text-body-md text-on-surface-variant">{{ \Illuminate\Support\Str::limit($partner->description, 130) }}</p>
                        <a href="{{ route('partners.index', ['q' => $partner->name]) }}" class="mt-4 inline-flex items-center gap-1.5 text-label-md text-primary hover:underline">
                            Profil Kemitraan
                            <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Lowongan Magang Terbaru --}}
    <section class="border-b border-outline-variant bg-background py-10 lg:py-section">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-lg">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-label-md uppercase tracking-wider text-primary">Karier &amp; Penempatan</p>
                    <h2 class="mt-1.5 font-headline text-headline-md text-secondary lg:text-headline-lg">Lowongan Magang Terbaru</h2>
                    <p class="mt-2 max-w-2xl text-body-md text-on-surface-variant">Peluang praktik kerja industri resmi dari perusahaan mitra {{ $profile->institution_name ?? 'Politeknik Cipta Teknologi' }}.</p>
                </div>
                <a href="{{ route('internships.index') }}" class="inline-flex items-center gap-1.5 text-label-lg text-primary hover:underline">
                    Lihat Semua Lowongan
                    <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($internships as $internship)
                    <article class="flex flex-col rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-md border border-outline-variant bg-surface">
                                @include('partials.partner-logo', ['partner' => $internship->partner])
                            </div>
                            @include('partials.status-badge', ['internship' => $internship])
                        </div>
                        <h3 class="mt-4 font-headline text-title-lg text-secondary">{{ $internship->title }}</h3>
                        <p class="mt-0.5 text-body-md text-on-surface-variant">{{ $internship->partner->name }}</p>
                        <p class="mt-3 flex items-center gap-1.5 text-body-md text-on-surface-variant">
                            <i data-lucide="map-pin" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                            {{ $internship->location }}
                        </p>
                        <p class="mt-1.5 flex items-center gap-1.5 text-body-md text-on-surface-variant">
                            <i data-lucide="calendar-clock" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                            Durasi: {{ $internship->duration }} &bull; Batas: {{ $internship->deadline->translatedFormat('d F Y') }}
                        </p>
                        <div class="mt-4 flex flex-1 items-end justify-between gap-3 border-t border-outline-variant pt-4">
                            <span class="rounded bg-background px-2.5 py-1 text-label-sm text-on-surface-variant">{{ $internship->target_majors ?? 'Semua Program Studi' }}</span>
                            <a href="{{ route('internships.show', $internship) }}" class="inline-flex items-center gap-1.5 text-label-md text-primary hover:underline">
                                Lihat Detail
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-lg border border-dashed border-outline-variant bg-surface p-10 text-center">
                        <i data-lucide="search-x" class="mx-auto h-8 w-8 text-outline" aria-hidden="true"></i>
                        <p class="mt-3 text-title-md text-secondary">Belum ada lowongan magang</p>
                        <p class="mt-1 text-body-md text-on-surface-variant">Silakan kembali lagi nanti untuk informasi lowongan terbaru.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Berita & Pengumuman --}}
    <section class="border-b border-outline-variant bg-surface py-10 lg:py-section">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-gutter-md lg:grid-cols-12 lg:gap-gutter-xl lg:px-gutter-lg">
            {{-- Berita --}}
            <div class="lg:col-span-8">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-label-md uppercase tracking-wider text-primary">Kabar Kampus</p>
                        <h2 class="mt-1.5 font-headline text-headline-md text-secondary">Berita Terbaru</h2>
                    </div>
                    <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1.5 text-label-lg text-primary hover:underline">
                        Semua Berita
                        <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                    </a>
                </div>

                @if ($featuredNews)
                    <article class="mt-6 overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-sm">
                        <img src="{{ $featuredNews->imageUrl() ?? asset('storage/seed/news-mou.png') }}" alt="{{ $featuredNews->title }}" class="h-56 w-full object-cover lg:h-72">
                        <div class="p-5 lg:p-6">
                            <div class="flex flex-wrap items-center gap-3 text-body-sm">
                                <span class="rounded bg-primary-container px-2.5 py-1 text-label-sm text-primary">{{ $featuredNews->category }}</span>
                                <span class="flex items-center gap-1.5 text-on-surface-variant">
                                    <i data-lucide="calendar" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    {{ $featuredNews->published_at->translatedFormat('d F Y') }}
                                </span>
                            </div>
                            <h3 class="mt-3 font-headline text-title-lg text-secondary lg:text-headline-sm">
                                <a href="{{ route('news.show', $featuredNews) }}" class="transition-colors hover:text-primary">{{ $featuredNews->title }}</a>
                            </h3>
                            <p class="mt-2 text-body-md text-on-surface-variant">{{ $featuredNews->excerpt }}</p>
                            <a href="{{ route('news.show', $featuredNews) }}" class="mt-3 inline-flex items-center gap-1.5 text-label-md text-primary hover:underline">
                                Baca Selengkapnya
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>

                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                        @foreach ($secondaryNews as $item)
                            <article class="flex flex-col rounded-lg border border-outline-variant bg-surface p-5">
                                <div class="flex flex-wrap items-center gap-2.5 text-body-sm">
                                    <span class="rounded bg-primary-container px-2.5 py-1 text-label-sm text-primary">{{ $item->category }}</span>
                                    <span class="text-on-surface-variant">{{ $item->published_at->translatedFormat('d F Y') }}</span>
                                </div>
                                <h3 class="mt-2.5 font-headline text-title-md text-secondary">
                                    <a href="{{ route('news.show', $item) }}" class="transition-colors hover:text-primary">{{ $item->title }}</a>
                                </h3>
                                <p class="mt-2 flex-1 text-body-md text-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->excerpt, 150) }}</p>
                                <a href="{{ route('news.show', $item) }}" class="mt-3 inline-flex items-center gap-1.5 text-label-md text-primary hover:underline">
                                    Baca Selengkapnya
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                </a>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="mt-6 rounded-lg border border-dashed border-outline-variant p-8 text-center text-body-md text-on-surface-variant">Belum ada berita yang diterbitkan.</p>
                @endif
            </div>

            {{-- Pengumuman --}}
            <div class="lg:col-span-4">
                <div class="flex items-end justify-between gap-3">
                    <div>
                        <p class="text-label-md uppercase tracking-wider text-primary">Informasi Resmi</p>
                        <h2 class="mt-1.5 font-headline text-headline-md text-secondary">Pengumuman</h2>
                    </div>
                    <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-1.5 text-label-md text-primary hover:underline">
                        Lihat Semua
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    </a>
                </div>

                <ul class="mt-6 divide-y divide-outline-variant overflow-hidden rounded-lg border border-outline-variant bg-surface">
                    @forelse ($announcements as $announcement)
                        <li>
                            <a href="{{ route('announcements.index', ['pengumuman' => $announcement->slug]) }}" class="block p-4 transition-colors hover:bg-background">
                                <p class="flex flex-wrap items-center gap-2 text-body-sm text-on-surface-variant">
                                    <span>{{ $announcement->published_at->translatedFormat('d F Y') }}</span>
                                    <span aria-hidden="true">&bull;</span>
                                    <span class="text-primary">{{ $announcement->category }}</span>
                                </p>
                                <p class="mt-1.5 text-title-sm text-secondary">{{ $announcement->title }}</p>
                            </a>
                        </li>
                    @empty
                        <li class="p-6 text-center text-body-md text-on-surface-variant">Belum ada pengumuman resmi.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </section>

    {{-- Fasilitas --}}
    <section class="bg-background py-10 lg:py-section">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-lg">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-label-md uppercase tracking-wider text-primary">Sarana &amp; Prasarana</p>
                    <h2 class="mt-1.5 font-headline text-headline-md text-secondary lg:text-headline-lg">Fasilitas Kampus Berstandar Industri</h2>
                </div>
                <a href="{{ route('facilities.index') }}" class="inline-flex items-center gap-1.5 text-label-lg text-primary hover:underline">
                    Jelajahi Fasilitas
                    <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($facilities as $facility)
                    <article class="overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-sm {{ $loop->first ? 'lg:col-span-2' : '' }}">
                        <img src="{{ $facility->imageUrl() ?? asset('storage/seed/lab-rpl.png') }}" alt="{{ $facility->name }}" class="h-48 w-full object-cover" loading="lazy">
                        <div class="p-5">
                            <p class="text-label-sm uppercase tracking-wide text-primary">{{ $facility->category }}</p>
                            <h3 class="mt-1.5 font-headline text-title-lg text-secondary">{{ $facility->name }}</h3>
                            <p class="mt-2 text-body-md text-on-surface-variant">{{ $facility->description }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
