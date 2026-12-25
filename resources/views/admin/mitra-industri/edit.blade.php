@extends('layouts.admin')

@section('title', 'Edit Mitra Industri')
@section('page-title', 'Mitra Industri')

@section('content')
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-body-sm text-on-surface-variant">
                <a href="{{ route('admin.mitra-industri.index') }}" class="transition-colors hover:text-primary">Mitra Industri</a>
                <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                <span class="text-on-surface" aria-current="page">Edit Mitra</span>
            </nav>
            <h1 class="mt-2 font-headline text-headline-sm text-secondary lg:text-headline-md">Edit Mitra: {{ $partner->name }}</h1>
            <p class="mt-2 max-w-2xl text-body-md text-on-surface-variant">
                Perbarui informasi perusahaan mitra. Perusahaan ini memiliki
                <strong class="text-secondary">{{ $partner->internships_count }}</strong> lowongan magang terkait.
            </p>
        </div>
        <a href="{{ route('admin.mitra-industri.index') }}" class="btn-secondary self-start lg:self-auto">
            <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i>
            Kembali ke Daftar
        </a>
    </div>

    <div class="mt-6">
        @include('admin.mitra-industri._form', [
            'partner' => $partner,
            'industries' => $industries,
            'submitLabel' => 'Simpan Perubahan',
        ])
    </div>
@endsection
