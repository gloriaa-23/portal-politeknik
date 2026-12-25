@extends('layouts.app')

@section('title', 'Program Studi — Portal Politeknik Cipta Teknologi')
@section('meta_description', 'Program studi Diploma III (D3) dan Sarjana Terapan (D4) Politeknik Cipta Teknologi yang dirancang bersama mitra industri.')

@section('content')
    @include('partials.page-header', [
        'items' => ['Program Studi' => null],
        'eyebrow' => 'Pendidikan Vokasi',
        'title' => 'Program Studi',
        'description' => 'Pilihan program pendidikan vokasi jenjang Diploma III (D3) dan Sarjana Terapan (D4) yang dirancang bersama mitra industri untuk membekali mahasiswa dengan keahlian teknis dan pengalaman kerja nyata.',
    ])

    <section class="bg-background py-10 lg:py-section">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-lg">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="inline-flex items-center gap-2 self-start rounded-md border border-outline-variant bg-surface px-3 py-1.5 text-label-md text-secondary">
                    <i data-lucide="graduation-cap" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                    {{ $d3Count }} Program D3 &bull; {{ $d4Count }} Program D4
                </p>
                <a href="{{ route('internships.index') }}" class="inline-flex items-center gap-1.5 text-label-lg text-primary hover:underline">
                    Lihat Lowongan Magang
                    <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($programs as $program)
                    <article class="flex flex-col overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-sm">
                        <div class="relative">
                            <img src="{{ $program->imageUrl() ?? asset('storage/seed/lab-rpl.png') }}" alt="{{ $program->name }}" class="h-44 w-full object-cover" loading="lazy">
                            <span class="absolute left-4 top-4 rounded bg-surface/95 px-2.5 py-1 text-label-sm text-secondary shadow-sm">{{ $program->degreeLabel() }}</span>
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <p class="inline-flex items-center gap-1.5 text-label-md text-primary">
                                <i data-lucide="badge-check" class="h-4 w-4" aria-hidden="true"></i>
                                Akreditasi {{ $program->accreditation ?? 'Unggul' }}
                            </p>
                            <h2 class="mt-1.5 font-headline text-title-lg text-secondary">
                                <a href="{{ route('study-programs.show', $program) }}" class="transition-colors hover:text-primary">{{ $program->name }}</a>
                            </h2>
                            <p class="mt-2 flex-1 text-body-md text-on-surface-variant">{{ $program->short_description }}</p>
                            <div class="mt-4 flex items-center gap-2 border-t border-outline-variant pt-4 text-body-sm text-on-surface-variant">
                                <i data-lucide="clock" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                                <span>{{ $program->duration_semesters }} Semester @if ($program->degree_title) &bull; {{ $program->degree_title }} @endif</span>
                            </div>
                            <a href="{{ route('study-programs.show', $program) }}" class="mt-4 inline-flex items-center gap-1.5 text-label-lg text-primary hover:underline">
                                Lihat Detail
                                <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-lg border border-dashed border-outline-variant bg-surface p-10 text-center">
                        <i data-lucide="graduation-cap" class="mx-auto h-8 w-8 text-outline" aria-hidden="true"></i>
                        <p class="mt-3 text-title-md text-secondary">Belum ada data program studi</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
