@extends('layouts.admin')

@section('title', 'Edit Lowongan Magang')
@section('page-title', 'Lowongan Magang')

@section('content')
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-body-sm text-on-surface-variant">
                <a href="{{ route('admin.lowongan-magang.index') }}" class="transition-colors hover:text-primary">Lowongan Magang</a>
                <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                <span class="text-on-surface" aria-current="page">Edit Lowongan</span>
            </nav>
            <h1 class="mt-2 font-headline text-headline-sm text-secondary lg:text-headline-md">Edit Lowongan: {{ $internship->title }}</h1>
            <p class="mt-2 max-w-2xl text-body-md text-on-surface-variant">Perbarui detail lowongan magang. Status efektif saat ini:
                <strong class="{{ $internship->is_open ? 'text-success' : 'text-error' }}">{{ $internship->is_open ? 'Tersedia' : 'Ditutup' }}</strong>.
            </p>
        </div>
        <a href="{{ route('admin.lowongan-magang.index') }}" class="btn-secondary self-start lg:self-auto">
            <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i>
            Kembali ke Daftar
        </a>
    </div>

    <div class="mt-6">
        @include('admin.lowongan-magang._form', [
            'internship' => $internship,
            'partners' => $partners,
            'submitLabel' => 'Simpan Perubahan',
        ])
    </div>
@endsection
