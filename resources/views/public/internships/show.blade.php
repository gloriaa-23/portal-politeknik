@extends('layouts.app')

@section('title', $internship->title . ' — Lowongan Magang ' . ($internship->partner->name ?? '') . ' | Portal Politeknik Cipta Teknologi')
@section('meta_description', \Illuminate\Support\Str::limit($internship->introText(), 155))

@section('content')
    @php
        $partner = $internship->partner;
        $responsibilities = $internship->responsibilityList();
        $requirements = $internship->requirementList();
        $benefits = $internship->benefitItems();
    @endphp

    @include('partials.page-header', [
        'items' => ['Lowongan Magang' => route('internships.index'), $internship->title => null],
        'eyebrow' => 'Detail Lowongan Magang',
        'title' => $internship->title,
    ])

    <section class="bg-background py-8 lg:py-12">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-lg">
            <a href="{{ route('internships.index') }}" class="inline-flex items-center gap-2 text-label-md text-on-surface-variant transition-colors hover:text-primary">
                <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i>
                <span>Kembali ke Daftar Lowongan</span>
            </a>

            <div class="mt-6 grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-gutter-xl">
                <div class="lg:col-span-8">
                    <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm lg:p-6">
                        <div class="flex flex-wrap items-center gap-2">
                            @include('partials.status-badge', ['internship' => $internship])
                            <span class="rounded-full bg-primary-container px-2.5 py-1 text-label-sm text-primary">{{ $partner->industry }}</span>
                            @if ($internship->quota)
                                <span class="rounded-full bg-background px-2.5 py-1 text-label-sm text-on-surface-variant">Kuota tersedia: {{ $internship->quota }} mahasiswa</span>
                            @endif
                        </div>

                        <h2 class="mt-4 font-headline text-headline-sm text-secondary lg:text-headline-md">{{ $internship->title }}</h2>
                        <p class="mt-1 text-title-md text-on-surface">{{ $partner->name }}</p>

                        <dl class="mt-5 grid grid-cols-1 gap-4 border-t border-outline-variant pt-5 sm:grid-cols-3">
                            <div>
                                <dt class="flex items-center gap-1.5 text-label-sm uppercase tracking-wide text-on-surface-variant">
                                    <i data-lucide="map-pin" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                                    Lokasi
                                </dt>
                                <dd class="mt-1 text-title-sm text-secondary">{{ $internship->location }}</dd>
                            </div>
                            <div>
                                <dt class="flex items-center gap-1.5 text-label-sm uppercase tracking-wide text-on-surface-variant">
                                    <i data-lucide="clock" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                                    Durasi
                                </dt>
                                <dd class="mt-1 text-title-sm text-secondary">{{ $internship->duration }}</dd>
                            </div>
                            <div>
                                <dt class="flex items-center gap-1.5 text-label-sm uppercase tracking-wide text-on-surface-variant">
                                    <i data-lucide="calendar-clock" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                                    Batas Lamaran
                                </dt>
                                <dd class="mt-1 text-title-sm text-secondary">{{ $internship->deadline->translatedFormat('d F Y') }}</dd>
                            </div>
                        </dl>

                        @if ($internship->target_majors)
                            <p class="mt-4 rounded-md bg-background px-3.5 py-2.5 text-body-md text-on-surface-variant">
                                <span class="text-label-md text-secondary">Program Studi Sasaran:</span>
                                {{ $internship->target_majors }}
                            </p>
                        @endif
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mt-6 rounded-lg border border-outline-variant bg-surface p-5 shadow-sm lg:p-6">
                        <h2 class="font-headline text-headline-sm text-secondary">Deskripsi Pekerjaan</h2>
                        @if ($internship->introText() !== '')
                            <p class="mt-4 text-body-lg text-on-surface-variant">{{ $internship->introText() }}</p>
                        @endif

                        @if (count($responsibilities) > 0)
                            <h3 class="mt-6 font-headline text-title-lg text-secondary">Tanggung Jawab Utama</h3>
                            <ul class="mt-3 space-y-2.5">
                                @foreach ($responsibilities as $item)
                                    <li class="flex items-start gap-3 text-body-md text-on-surface-variant lg:text-body-lg">
                                        <span class="mt-2.5 h-1.5 w-1.5 shrink-0 rounded-full bg-primary" aria-hidden="true"></span>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    {{-- Persyaratan --}}
                    <div class="mt-6 rounded-lg border border-outline-variant bg-surface p-5 shadow-sm lg:p-6">
                        <h2 class="flex items-center gap-2 font-headline text-headline-sm text-secondary">
                            <i data-lucide="clipboard-check" class="h-5 w-5 text-primary" aria-hidden="true"></i>
                            Persyaratan Magang
                        </h2>
                        <ul class="mt-4 space-y-3">
                            @foreach ($requirements as $requirement)
                                <li class="flex items-start gap-3 text-body-md text-on-surface-variant lg:text-body-lg">
                                    <i data-lucide="check-circle-2" class="mt-1 h-4 w-4 shrink-0 text-primary" aria-hidden="true"></i>
                                    <span>{{ $requirement }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Manfaat --}}
                    @if (count($benefits) > 0)
                        <div class="mt-6">
                            <h2 class="font-headline text-headline-sm text-secondary">Manfaat Program Magang</h2>
                            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                @foreach ($benefits as $benefit)
                                    <div class="rounded-lg border border-outline-variant bg-surface p-4">
                                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-primary-container text-primary">
                                            <i data-lucide="{{ ['wallet', 'users', 'file-badge', 'award'][$loop->index % 4] }}" class="h-4 w-4" aria-hidden="true"></i>
                                        </span>
                                        <h3 class="mt-3 font-headline text-title-md text-secondary">{{ $benefit['title'] }}</h3>
                                        @if ($benefit['description'] !== '')
                                            <p class="mt-1 text-body-md text-on-surface-variant">{{ $benefit['description'] }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <aside class="space-y-6 lg:col-span-4">
                    {{-- Ajakan Mendaftar --}}
                    <div class="rounded-lg border border-primary/25 bg-surface p-5 shadow-sm lg:sticky lg:top-24">
                        <h2 class="font-headline text-title-lg text-secondary">Siap Mendaftar?</h2>
                        @if ($internship->is_open)
                            <p class="mt-2 text-body-md text-on-surface-variant">
                                Pastikan berkas CV dan transkrip nilai Anda sudah siap sebelum batas penutupan pada
                                <strong class="text-secondary">{{ $internship->deadline->translatedFormat('d F Y') }}</strong>.
                            </p>
                            @if ($internship->application_url)
                                <a href="{{ $internship->application_url }}" target="_blank" rel="noopener noreferrer" class="btn-primary mt-4 w-full">
                                    Daftar Magang Sekarang
                                    <i data-lucide="external-link" class="h-4 w-4" aria-hidden="true"></i>
                                </a>
                                <p class="mt-2 text-center text-body-sm text-on-surface-variant">Pendaftaran diproses melalui situs resmi {{ $partner->name }}.</p>
                            @else
                                <a href="{{ route('contact') }}" class="btn-primary mt-4 w-full">
                                    Hubungi Pusat Karier
                                    <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                                </a>
                            @endif
                        @else
                            <div class="mt-3 rounded-md bg-error-container px-4 py-3 text-body-md text-on-error-container">
                                <p class="flex items-start gap-2">
                                    <i data-lucide="alert-triangle" class="mt-0.5 h-4 w-4 shrink-0" aria-hidden="true"></i>
                                    <span>
                                        @if ($internship->deadline->copy()->endOfDay()->isPast())
                                            Batas lamaran telah berakhir pada {{ $internship->deadline->translatedFormat('d F Y') }}. Pendaftaran untuk lowongan ini sudah ditutup.
                                        @else
                                            Lowongan ini sedang ditutup oleh perusahaan mitra. Pendaftaran tidak tersedia saat ini.
                                        @endif
                                    </span>
                                </p>
                            </div>
                            <button type="button" disabled aria-disabled="true" class="mt-4 inline-flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-md bg-outline-variant px-5 py-2.5 text-label-lg text-on-surface-variant">
                                <i data-lucide="lock" class="h-4 w-4" aria-hidden="true"></i>
                                Pendaftaran Ditutup
                            </button>
                            <a href="{{ route('internships.index', ['status' => 'tersedia']) }}" class="mt-3 inline-flex w-full items-center justify-center gap-1.5 text-label-md text-primary hover:underline">
                                Lihat Lowongan yang Masih Tersedia
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            </a>
                        @endif
                    </div>

                    {{-- Profil Perusahaan --}}
                    <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
                        <p class="text-label-md uppercase tracking-wider text-primary">Profil Perusahaan Mitra</p>
                        <div class="mt-3 flex items-center gap-3">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-md border border-outline-variant bg-surface">
                                @include('partials.partner-logo', ['partner' => $partner])
                            </div>
                            <div>
                                <h3 class="font-headline text-title-md text-secondary">{{ $partner->name }}</h3>
                                <p class="text-body-sm text-on-surface-variant">
                                    {{ $partner->industry }}@if ($partner->partnership_year) &bull; Mitra sejak {{ $partner->partnership_year }}@endif
                                </p>
                            </div>
                        </div>
                        <p class="mt-3 text-body-md text-on-surface-variant">{{ $partner->description }}</p>
                        <ul class="mt-4 space-y-2 text-body-md text-on-surface-variant">
                            <li class="flex items-start gap-2">
                                <i data-lucide="map-pin" class="mt-1 h-4 w-4 shrink-0 text-primary" aria-hidden="true"></i>
                                <span>{{ $partner->location }}</span>
                            </li>
                            @if ($partner->website)
                                <li class="flex items-start gap-2">
                                    <i data-lucide="globe" class="mt-1 h-4 w-4 shrink-0 text-primary" aria-hidden="true"></i>
                                    <a href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer" class="break-all text-primary hover:underline">{{ $partner->websiteHost() }}</a>
                                </li>
                            @endif
                        </ul>
                        <div class="mt-4 flex flex-col gap-2 border-t border-outline-variant pt-4">
                            @if ($partner->website)
                                <a href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer" class="btn-secondary w-full">
                                    Kunjungi Situs Perusahaan
                                    <i data-lucide="external-link" class="h-4 w-4" aria-hidden="true"></i>
                                </a>
                            @endif
                            <a href="{{ route('partners.index', ['q' => $partner->name]) }}" class="inline-flex items-center justify-center gap-1.5 py-1.5 text-label-md text-primary hover:underline">
                                Lihat Direktori Mitra
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>

            {{-- Lowongan Terkait --}}
            @if ($related->count() > 0)
                <div class="mt-12 border-t border-outline-variant pt-8">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <p class="text-label-md uppercase tracking-wider text-primary">Peluang Serupa</p>
                            <h2 class="mt-1.5 font-headline text-headline-sm text-secondary">Lowongan Magang Terkait</h2>
                        </div>
                        <a href="{{ route('internships.index') }}" class="inline-flex items-center gap-1.5 text-label-lg text-primary hover:underline">
                            Lihat Semua Lowongan
                            <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                        </a>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($related as $item)
                            <article class="flex flex-col rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-md border border-outline-variant bg-surface">
                                        @include('partials.partner-logo', ['partner' => $item->partner])
                                    </div>
                                    @include('partials.status-badge', ['internship' => $item])
                                </div>
                                <h3 class="mt-4 font-headline text-title-lg text-secondary">{{ $item->title }}</h3>
                                <p class="mt-0.5 text-body-md text-on-surface-variant">{{ $item->partner->name }}</p>
                                <p class="mt-3 text-body-md text-on-surface-variant">{{ $item->location }} &bull; {{ $item->duration }}</p>
                                <p class="mt-1 text-body-md text-on-surface-variant">Batas: {{ $item->deadline->translatedFormat('d F Y') }}</p>
                                <div class="mt-4 flex flex-1 items-end justify-between gap-3 border-t border-outline-variant pt-4">
                                    <span class="rounded bg-background px-2.5 py-1 text-label-sm text-on-surface-variant">{{ $item->target_majors ?? 'Semua Prodi' }}</span>
                                    <a href="{{ route('internships.show', $item) }}" class="inline-flex items-center gap-1.5 text-label-md text-primary hover:underline">
                                        Lihat Detail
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
