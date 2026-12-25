@extends('layouts.app')

@section('title', 'Profil Institusi — Portal Politeknik Cipta Teknologi')
@section('meta_description', 'Sejarah, sambutan direktur, visi dan misi, nilai institusi, serta prestasi Politeknik Cipta Teknologi.')

@section('content')
    @php
        $historyParagraphs = array_values(array_filter(array_map('trim', preg_split('/\R{2,}/', (string) $profile->history) ?: [])));
        $milestones = [
            ['year' => '2008', 'title' => 'Pendirian Kampus', 'text' => 'Resmi berdiri dengan tiga program studi awal: Teknik Informatika, Teknik Mesin, dan Teknik Elektro.'],
            ['year' => '2015', 'title' => 'Pembukaan D3 Akuntansi & LSP', 'text' => 'Membuka program studi Akuntansi dan mendirikan Lembaga Sertifikasi Profesi (LSP-P1) berlisensi BNSP.'],
            ['year' => '2020', 'title' => 'Program Sarjana Terapan (D4)', 'text' => 'Meluncurkan D4 Teknologi Rekayasa Perangkat Lunak dengan skema magang industri 2 semester.'],
            ['year' => '2025', 'title' => 'Akreditasi Unggul & 48 Mitra', 'text' => 'Meraih predikat Akreditasi Unggul institusi serta mengoperasikan portal terpadu Mitra & Lowongan Magang.'],
        ];
        $values = [
            ['icon' => 'shield-check', 'title' => 'Integritas', 'text' => 'Menjunjung tinggi kejujuran akademik, disiplin kerja, dan tanggung jawab profesional.'],
            ['icon' => 'award', 'title' => 'Kompetensi', 'text' => 'Berorientasi pada penguasaan keterampilan teknis terukur dan tersertifikasi.'],
            ['icon' => 'lightbulb', 'title' => 'Inovasi', 'text' => 'Mendorong rekayasa teknologi tepat guna dan pemecahan masalah industri secara kreatif.'],
            ['icon' => 'handshake', 'title' => 'Kolaborasi', 'text' => 'Membangun sinergi berkelanjutan antara sivitas akademika dan mitra industri.'],
        ];
        $achievements = [
            ['tag' => 'Institusi', 'year' => '2025', 'title' => 'Politeknik Swasta Terbaik Bidang Kemitraan Industri', 'text' => 'Penghargaan dari Direktorat Pendidikan Vokasi atas tingkat penyerapan lulusan mencapai 94% dalam enam bulan pasca kelulusan.'],
            ['tag' => 'Mahasiswa', 'year' => '2026', 'title' => 'Juara 1 Kontes Robotika & Otomasi Vokasi Nasional', 'text' => 'Tim mahasiswa D3 Teknik Elektro dan D3 Teknik Mesin meraih medali emas kategori sistem kendali lengan robot industri.'],
            ['tag' => 'Riset Terapan', 'year' => '2025', 'title' => 'Finalis Kompetisi Keamanan Siber & Rekayasa Perangkat Lunak', 'text' => 'Delegasi D4 Teknologi Rekayasa Perangkat Lunak masuk tiga besar nasional dalam pengembangan sistem audit keamanan aplikasi web.'],
        ];
    @endphp

    @include('partials.page-header', [
        'items' => ['Profil Institusi' => null],
        'eyebrow' => 'Profil Institusi',
        'title' => 'Mengenal lebih dekat perjalanan ' . ($profile->institution_name ?? 'Politeknik Cipta Teknologi'),
        'description' => 'Institusi pendidikan tinggi vokasi yang berfokus pada kompetensi profesional, riset terapan, dan kemitraan industri nasional.',
    ])

    {{-- Sejarah --}}
    <section class="border-b border-outline-variant bg-surface py-10 lg:py-section">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-gutter-md lg:grid-cols-12 lg:gap-gutter-xl lg:px-gutter-lg">
            <div class="lg:col-span-7">
                <p class="text-label-md uppercase tracking-wider text-primary">Rekam Jejak</p>
                <h2 class="mt-2 font-headline text-headline-md text-secondary lg:text-headline-lg">Sejarah {{ $profile->institution_name ?? 'Politeknik Cipta Teknologi' }}</h2>
                <div class="mt-5 space-y-4">
                    @foreach ($historyParagraphs as $paragraph)
                        <p class="text-body-lg text-on-surface-variant">{{ $paragraph }}</p>
                    @endforeach
                </div>

                @if ($profile->founded_year || $profile->accreditation)
                    <div class="mt-6 flex flex-wrap gap-3">
                        @if ($profile->founded_year)
                            <span class="inline-flex items-center gap-2 rounded-md bg-primary-container px-3 py-1.5 text-label-md text-on-primary-container">
                                <i data-lucide="calendar" class="h-4 w-4" aria-hidden="true"></i>
                                Berdiri sejak {{ $profile->founded_year }}
                            </span>
                        @endif
                        @if ($profile->accreditation)
                            <span class="inline-flex items-center gap-2 rounded-md bg-success-container px-3 py-1.5 text-label-md text-on-success-container">
                                <i data-lucide="badge-check" class="h-4 w-4" aria-hidden="true"></i>
                                Terakreditasi {{ $profile->accreditation }} BAN-PT
                            </span>
                        @endif
                    </div>
                @endif
            </div>

            <div class="lg:col-span-5">
                <ol class="relative space-y-6 border-l-2 border-outline-variant pl-6">
                    @foreach ($milestones as $milestone)
                        <li class="relative">
                            <span class="absolute -left-[31px] flex h-4 w-4 items-center justify-center rounded-full border-2 border-primary bg-surface" aria-hidden="true"></span>
                            <p class="font-headline text-title-lg tabular-nums text-primary">{{ $milestone['year'] }}</p>
                            <p class="mt-0.5 font-headline text-title-md text-secondary">{{ $milestone['title'] }}</p>
                            <p class="mt-1 text-body-md text-on-surface-variant">{{ $milestone['text'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- Sambutan Direktur --}}
    @if ($director)
        <section class="border-b border-outline-variant bg-background py-10 lg:py-section">
            <div class="mx-auto grid max-w-7xl grid-cols-1 items-start gap-8 px-gutter-md lg:grid-cols-12 lg:gap-gutter-xl lg:px-gutter-lg">
                <div class="lg:col-span-4">
                    <div class="rounded-lg border border-outline-variant bg-surface p-4 shadow-sm">
                        <img src="{{ $director->photoUrl() ?? asset('storage/seed/director.png') }}" alt="{{ $director->name }}, {{ $director->position }}" class="h-80 w-full rounded object-cover object-top">
                        <div class="px-1 pt-4 pb-1">
                            <h3 class="font-headline text-title-md text-secondary">{{ $director->name }}</h3>
                            <p class="mt-0.5 text-body-sm text-on-surface-variant">{{ $director->position }}@if ($director->period) ({{ $director->period }})@endif</p>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-8">
                    <p class="text-label-md uppercase tracking-wider text-primary">Sambutan &amp; Profil Pimpinan</p>
                    <h2 class="mt-2 font-headline text-headline-md text-secondary lg:text-headline-lg">{{ $director->greeting_title }}</h2>
                    <div class="mt-5 space-y-4">
                        @foreach ($director->greetingParagraphs() as $paragraph)
                            <p class="text-body-lg text-on-surface-variant">{{ $paragraph }}</p>
                        @endforeach
                    </div>
                    <dl class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-3">
                        @foreach ([['Pendidikan Terakhir', $director->education], ['Bidang Keahlian', $director->expertise], ['Sertifikasi', $director->certification]] as [$label, $value])
                            @if ($value)
                                <div class="rounded-lg border border-outline-variant bg-surface p-4">
                                    <dt class="text-label-sm uppercase tracking-wide text-on-surface-variant">{{ $label }}</dt>
                                    <dd class="mt-1 text-title-sm text-secondary">{{ $value }}</dd>
                                </div>
                            @endif
                        @endforeach
                    </dl>
                </div>
            </div>
        </section>
    @endif

    {{-- Visi & Misi --}}
    <section class="border-b border-outline-variant bg-surface py-10 lg:py-section">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-lg">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-gutter-lg">
                <div class="flex flex-col justify-between rounded-lg bg-secondary p-6 text-on-secondary lg:col-span-5 lg:p-8">
                    <div>
                        <p class="text-label-md uppercase tracking-wider text-secondary-container">Arah Strategis 2030</p>
                        <h2 class="mt-2 font-headline text-headline-sm text-white">Visi Institusi</h2>
                        <p class="mt-4 text-body-lg text-secondary-container">&ldquo;{{ $vision }}&rdquo;</p>
                    </div>
                    <div class="mt-6 flex items-center gap-2 text-label-md text-white/80">
                        <i data-lucide="compass" class="h-4 w-4" aria-hidden="true"></i>
                        <span>Kompeten &bull; Berintegritas &bull; Siap Industri</span>
                    </div>
                </div>
                <div class="rounded-lg border border-outline-variant bg-surface p-6 shadow-sm lg:col-span-7 lg:p-8">
                    <p class="text-label-md uppercase tracking-wider text-primary">Empat Pilar Penyelenggaraan</p>
                    <h2 class="mt-2 font-headline text-headline-sm text-secondary">Misi Institusi</h2>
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

    {{-- Nilai Institusi --}}
    <section class="border-b border-outline-variant bg-background py-10 lg:py-section">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-lg">
            <div class="max-w-2xl">
                <p class="text-label-md uppercase tracking-wider text-primary">Budaya Akademik</p>
                <h2 class="mt-2 font-headline text-headline-md text-secondary lg:text-headline-lg">Nilai-Nilai Institusi</h2>
            </div>
            <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($values as $value)
                    <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-md bg-primary-container text-primary">
                            <i data-lucide="{{ $value['icon'] }}" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <h3 class="mt-4 font-headline text-title-lg text-secondary">{{ $value['title'] }}</h3>
                        <p class="mt-1.5 text-body-md text-on-surface-variant">{{ $value['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Prestasi --}}
    <section class="bg-surface py-10 lg:py-section">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-lg">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-label-md uppercase tracking-wider text-primary">Rekognisi Nasional</p>
                    <h2 class="mt-2 font-headline text-headline-md text-secondary lg:text-headline-lg">Prestasi Kampus &amp; Mahasiswa</h2>
                </div>
                <a href="{{ route('news.index', ['kategori' => 'Prestasi Mahasiswa']) }}" class="inline-flex items-center gap-1.5 text-label-lg text-primary hover:underline">
                    Lihat Berita Prestasi
                    <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                </a>
            </div>
            <div class="mt-8 grid grid-cols-1 gap-5 lg:grid-cols-3">
                @foreach ($achievements as $achievement)
                    <article class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
                        <div class="flex items-center justify-between gap-3">
                            <span class="rounded bg-primary-container px-2.5 py-1 text-label-sm text-primary">{{ $achievement['tag'] }}</span>
                            <span class="font-headline text-title-md tabular-nums text-on-surface-variant">{{ $achievement['year'] }}</span>
                        </div>
                        <h3 class="mt-3 font-headline text-title-lg text-secondary">{{ $achievement['title'] }}</h3>
                        <p class="mt-2 text-body-md text-on-surface-variant">{{ $achievement['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
