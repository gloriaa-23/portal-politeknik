@extends('layouts.app')

@section('title', 'Fasilitas — Portal Politeknik Cipta Teknologi')
@section('meta_description', 'Fasilitas kampus Politeknik Cipta Teknologi: laboratorium komputer, bengkel teknik, perpustakaan, ruang kuliah, dan area aktivitas mahasiswa.')

@section('content')
    @include('partials.page-header', [
        'items' => ['Fasilitas' => null],
        'eyebrow' => 'Sarana & Prasarana',
        'title' => 'Fasilitas Kampus',
        'description' => 'Sarana pembelajaran vokasi berstandar industri yang dirancang untuk menunjang praktikum intensif, riset terapan, dan pengembangan aktivitas kemahasiswaan.',
    ])

    <section class="bg-background py-8 lg:py-12">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-lg">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('facilities.index') }}"
                       class="rounded-full px-3.5 py-1.5 text-label-md transition-colors {{ $category === '' ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface text-on-surface hover:border-primary hover:text-primary' }}">
                        Semua Fasilitas
                    </a>
                    @foreach ($categories as $item)
                        <a href="{{ route('facilities.index', ['kategori' => $item]) }}"
                           class="rounded-full px-3.5 py-1.5 text-label-md transition-colors {{ $category === $item ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface text-on-surface hover:border-primary hover:text-primary' }}">
                            {{ $item }}
                        </a>
                    @endforeach
                </div>
                <p class="flex items-center gap-2 text-body-md text-on-surface-variant">
                    <i data-lucide="building-2" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                    Menampilkan {{ $facilities->total() }} fasilitas
                </p>
            </div>

            @if ($facilities->count() > 0)
                <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($facilities as $facility)
                        <article class="flex flex-col overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-sm">
                            <div class="relative">
                                <img src="{{ $facility->imageUrl() ?? asset('storage/seed/lab-rpl.png') }}" alt="{{ $facility->name }}" class="h-48 w-full object-cover" loading="lazy">
                                <span class="absolute left-4 top-4 rounded bg-surface/95 px-2.5 py-1 text-label-sm text-primary shadow-sm">{{ $facility->category }}</span>
                            </div>
                            <div class="flex flex-1 flex-col p-5">
                                @if ($facility->building_location)
                                    <p class="flex items-center gap-1.5 text-body-sm text-on-surface-variant">
                                        <i data-lucide="map-pin" class="h-3.5 w-3.5 text-primary" aria-hidden="true"></i>
                                        {{ $facility->building_location }}
                                    </p>
                                @endif
                                <h2 class="mt-1.5 font-headline text-title-lg text-secondary">{{ $facility->name }}</h2>
                                <p class="mt-2 flex-1 text-body-md text-on-surface-variant">{{ $facility->description }}</p>
                                @if ($facility->capacity)
                                    <p class="mt-4 flex items-center gap-2 border-t border-outline-variant pt-4 text-label-md text-secondary">
                                        <i data-lucide="users" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                                        {{ $facility->capacity }}
                                    </p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $facilities->links() }}
                </div>
            @else
                <div class="mt-6 rounded-lg border border-dashed border-outline-variant bg-surface px-6 py-12 text-center">
                    <i data-lucide="building-2" class="mx-auto h-10 w-10 text-outline" aria-hidden="true"></i>
                    <h2 class="mt-4 font-headline text-title-lg text-secondary">Fasilitas Tidak Ditemukan</h2>
                    <p class="mx-auto mt-2 max-w-lg text-body-md text-on-surface-variant">Belum ada fasilitas kampus untuk kategori yang Anda pilih.</p>
                    <a href="{{ route('facilities.index') }}" class="btn-primary mt-5">Lihat Semua Fasilitas</a>
                </div>
            @endif
        </div>
    </section>
@endsection
