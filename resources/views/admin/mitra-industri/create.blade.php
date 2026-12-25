@extends('layouts.admin')

@section('title', 'Tambah Mitra Industri')
@section('page-title', 'Mitra Industri')

@section('content')
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-body-sm text-on-surface-variant">
                <a href="{{ route('admin.mitra-industri.index') }}" class="transition-colors hover:text-primary">Mitra Industri</a>
                <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                <span class="text-on-surface" aria-current="page">Tambah Mitra</span>
            </nav>
            <h1 class="mt-2 font-headline text-headline-sm text-secondary lg:text-headline-md">Tambah Mitra Industri</h1>
            <p class="mt-2 max-w-2xl text-body-md text-on-surface-variant">Lengkapi data perusahaan mitra baru. Data akan langsung tampil pada halaman publik Mitra Industri.</p>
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
            'submitLabel' => 'Simpan Mitra Industri',
        ])
    </div>
@endsection
