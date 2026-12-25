@extends('layouts.app')

@section('title', $program->name . ' — Portal Politeknik Cipta Teknologi')
@section('meta_description', \Illuminate\Support\Str::limit($program->short_description, 155))

@section('content')
    @php
        $descriptionParagraphs = array_values(array_filter(array_map('trim', preg_split('/\R{2,}/', (string) $program->description) ?: [])));
        $competencies = (array) ($program->competencies ?? []);
        $careers = (array) ($program->career_prospects ?? []);
        $facilities = (array) ($program->supporting_facilities ?? []);
    @endphp

    @include('partials.page-header', [
        'items' => ['Program Studi' => route('study-programs.index'), $program->name => null],
        'eyebrow' => $program->degreeLabel(),
        'title' => $program->name,
    ])

    <section class="bg-background py-8 lg:py-12">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-lg">
            <a href="{{ route('study-programs.index') }}" class="inline-flex items-center gap-2 text-label-md text-on-surface-variant transition-colors hover:text-primary">
                <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i>
                <span>Kembali ke Program Studi</span>
            </a>

            <div class="mt-6 grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-gutter-xl">
                <div class="lg:col-span-8">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded bg-primary px-2.5 py-1 text-label-md text-on-primary">{{ $program->degreeLabel() }}</span>
                        <span class="inline-flex items-center gap-1.5 rounded bg-primary-container px-2.5 py-1 text-label-md text-primary">
                            <i data-lucide="badge-check" class="h-4 w-4" aria-hidden="true"></i>
                            Akreditasi {{ $program->accreditation ?? 'Unggul' }} BAN-PT
                        </span>
                    </div>
                    <p class="mt-4 text-body-lg text-on-surface-variant">{{ $program->short_description }}</p>

                    <dl class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="rounded-lg border border-outline-variant bg-surface p-4">
                            <dt class="flex items-center gap-1.5 text-label-sm uppercase tracking-wide text-on-surface-variant">
                                <i data-lucide="clock" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                                Durasi Studi
                            </dt>
                            <dd class="mt-1.5 text-title-md text-secondary">{{ $program->durationLabel() }}</dd>
                        </div>
                        <div class="rounded-lg border border-outline-variant bg-surface p-4">
                            <dt class="flex items-center gap-1.5 text-label-sm uppercase tracking-wide text-on-surface-variant">
                                <i data-lucide="graduation-cap" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                                Gelar Lulusan
                            </dt>
                            <dd class="mt-1.5 text-title-md text-secondary">{{ $program->degree_title ?? '-' }}</dd>
                        </div>
                        <div class="rounded-lg border border-outline-variant bg-surface p-4">
                            <dt class="flex items-center gap-1.5 text-label-sm uppercase tracking-wide text-on-surface-variant">
                                <i data-lucide="briefcase" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                                Skema Magang
                            </dt>
                            <dd class="mt-1.5 text-title-md text-secondary">{{ $program->internship_scheme ?? '1 Semester Industri' }}</dd>
                        </div>
                    </dl>

                    @if (count($descriptionParagraphs) > 0)
                        <div class="mt-8 rounded-lg border border-outline-variant bg-surface p-5 lg:p-6">
                            <h2 class="font-headline text-headline-sm text-secondary">Deskripsi Program Studi</h2>
                            <div class="mt-4 space-y-4">
                                @foreach ($descriptionParagraphs as $paragraph)
                                    <p class="text-body-lg text-on-surface-variant">{{ $paragraph }}</p>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if (count($competencies) > 0)
                        <div class="mt-6">
                            <h2 class="font-headline text-headline-sm text-secondary">Kompetensi Lulusan</h2>
                            <ol class="mt-4 space-y-3">
                                @foreach ($competencies as $competency)
                                    <li class="flex items-start gap-3">
                                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary text-label-sm text-on-primary">{{ $loop->iteration }}</span>
                                        <span class="text-body-lg text-on-surface-variant">{{ $competency }}</span>
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    @endif

                    @if (count($careers) > 0)
                        <div class="mt-8">
                            <h2 class="font-headline text-headline-sm text-secondary">Peluang Karier</h2>
                            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                @foreach ($careers as $career)
                                    <div class="rounded-lg border border-outline-variant bg-surface p-4">
                                        <p class="flex items-center gap-2 font-headline text-title-md text-secondary">
                                            <i data-lucide="briefcase" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                                            {{ $career['title'] ?? '' }}
                                        </p>
                                        @if (! empty($career['description']))
                                            <p class="mt-1.5 text-body-md text-on-surface-variant">{{ $career['description'] }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if (count($facilities) > 0)
                        <div class="mt-8">
                            <h2 class="font-headline text-headline-sm text-secondary">Fasilitas Pendukung</h2>
                            <ul class="mt-4 space-y-3">
                                @foreach ($facilities as $facility)
                                    <li class="flex items-start gap-3 text-body-lg text-on-surface-variant">
                                        <i data-lucide="check-circle-2" class="mt-1 h-4 w-4 shrink-0 text-primary" aria-hidden="true"></i>
                                        <span>{{ $facility }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($program->certification)
                        <div class="mt-8 rounded-lg border border-primary/25 bg-primary-container/60 p-5">
                            <h2 class="flex items-center gap-2 font-headline text-title-lg text-secondary">
                                <i data-lucide="file-badge" class="h-5 w-5 text-primary" aria-hidden="true"></i>
                                Sertifikasi Kompetensi
                            </h2>
                            <p class="mt-2 text-body-md text-on-surface-variant">{{ $program->certification }}</p>
                        </div>
                    @endif
                </div>

                <aside class="lg:col-span-4">
                    <div class="overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-sm lg:sticky lg:top-24">
                        <img src="{{ $program->imageUrl() ?? asset('storage/seed/lab-rpl.png') }}" alt="{{ $program->name }}" class="h-56 w-full object-cover">
                        <div class="p-5">
                            <h2 class="font-headline text-title-lg text-secondary">Tertarik Bergabung?</h2>
                            <p class="mt-2 text-body-md text-on-surface-variant">Temukan lowongan magang industri yang relevan dengan program studi {{ $program->name }}.</p>
                            <a href="{{ route('internships.index', ['q' => $program->internshipKeywords()[0] ?? $program->name]) }}" class="btn-primary mt-4 w-full">
                                Lihat Lowongan Terkait
                                <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                            </a>
                            <a href="{{ route('partners.index') }}" class="btn-secondary mt-3 w-full">
                                Jelajahi Mitra Industri
                            </a>
                        </div>
                    </div>
                </aside>
            </div>

            {{-- Lowongan Terkait --}}
            <div class="mt-12 border-t border-outline-variant pt-8">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-label-md uppercase tracking-wider text-primary">Penyaluran Industri</p>
                        <h2 class="mt-1.5 font-headline text-headline-sm text-secondary">Lowongan Magang Terkait Program Studi</h2>
                    </div>
                    <a href="{{ route('internships.index') }}" class="inline-flex items-center gap-1.5 text-label-lg text-primary hover:underline">
                        Lihat Semua Lowongan
                        <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @forelse ($relatedInternships as $internship)
                        <article class="flex flex-col rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-md border border-outline-variant bg-surface">
                                    @include('partials.partner-logo', ['partner' => $internship->partner])
                                </div>
                                @include('partials.status-badge', ['internship' => $internship])
                            </div>
                            <h3 class="mt-4 font-headline text-title-lg text-secondary">{{ $internship->title }}</h3>
                            <p class="mt-0.5 text-body-md text-on-surface-variant">{{ $internship->partner->name }}</p>
                            <p class="mt-3 text-body-md text-on-surface-variant">{{ $internship->location }} &bull; {{ $internship->duration }}</p>
                            <p class="mt-1 text-body-md text-on-surface-variant">Batas: {{ $internship->deadline->translatedFormat('d F Y') }}</p>
                            <div class="mt-4 flex flex-1 items-end justify-between gap-3 border-t border-outline-variant pt-4">
                                <span class="rounded bg-background px-2.5 py-1 text-label-sm text-on-surface-variant">{{ $internship->target_majors ?? 'Semua Prodi' }}</span>
                                <a href="{{ route('internships.show', $internship) }}" class="inline-flex items-center gap-1.5 text-label-md text-primary hover:underline">
                                    Lihat Detail
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    @empty
                        <p class="col-span-full rounded-lg border border-dashed border-outline-variant bg-surface p-8 text-center text-body-md text-on-surface-variant">Belum ada lowongan magang yang terkait dengan program studi ini.</p>
                    @endforelse
                </div>
            </div>

            @if ($otherPrograms->count() > 0)
                <div class="mt-12 border-t border-outline-variant pt-8">
                    <h2 class="font-headline text-headline-sm text-secondary">Program Studi Lainnya</h2>
                    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
                        @foreach ($otherPrograms as $other)
                            <a href="{{ route('study-programs.show', $other) }}" class="group rounded-lg border border-outline-variant bg-surface p-4 transition-colors hover:border-primary">
                                <p class="text-label-sm uppercase tracking-wide text-primary">{{ $other->degreeLabel() }}</p>
                                <p class="mt-1 font-headline text-title-md text-secondary group-hover:text-primary">{{ $other->name }}</p>
                                <p class="mt-1 text-body-sm text-on-surface-variant">{{ $other->durationLabel() }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
