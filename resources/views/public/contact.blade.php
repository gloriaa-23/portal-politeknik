@extends('layouts.app')

@section('title', 'Kontak — Portal Politeknik Cipta Teknologi')
@section('meta_description', 'Kontak dan lokasi kampus Politeknik Cipta Teknologi: alamat, telepon, email, jam layanan, dan kanal media sosial resmi.')

@section('content')
    @php
        $phone = $profile->phone ?? '(021) 5890-4412';
        $partnershipPhone = $profile->partnership_phone ?? '(021) 5890-4415';
        $email = $profile->email ?? 'info@politeknikciptateknologi.ac.id';
        $partnershipEmail = $profile->partnership_email ?? 'kemitraan@politeknikciptateknologi.ac.id';
        $services = [
            ['icon' => 'landmark', 'name' => 'Bagian Administrasi Akademik (BAAK)', 'contact' => 'baak@politeknikciptateknologi.ac.id • Ext. 101'],
            ['icon' => 'briefcase', 'name' => 'Pusat Karier & Penempatan Magang', 'contact' => 'magang@politeknikciptateknologi.ac.id • Ext. 204'],
            ['icon' => 'handshake', 'name' => 'Humas & Kemitraan Industri', 'contact' => 'kemitraan@politeknikciptateknologi.ac.id • Ext. 302'],
        ];
    @endphp

    @include('partials.page-header', [
        'items' => ['Kontak' => null],
        'eyebrow' => 'Hubungi Kami',
        'title' => 'Kontak & Lokasi Kampus',
        'description' => 'Hubungi layanan informasi resmi Politeknik Cipta Teknologi untuk kebutuhan administrasi akademik, kemitraan industri, maupun kunjungan kampus.',
    ])

    <section class="bg-background py-8 lg:py-12">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-lg">
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-md bg-primary-container text-primary">
                        <i data-lucide="map-pin" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <h2 class="mt-4 font-headline text-title-md text-secondary">Alamat Kampus</h2>
                    <p class="mt-2 text-body-md text-on-surface-variant">{{ $profile->address ?? 'Jl. Teknologi Raya No. 88, Kawasan Pendidikan Terpadu, Jakarta Selatan 12540, Indonesia.' }}</p>
                </div>
                <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-md bg-primary-container text-primary">
                        <i data-lucide="phone" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <h2 class="mt-4 font-headline text-title-md text-secondary">Nomor Telepon</h2>
                    <p class="mt-2 text-body-md text-on-surface-variant">Sentral: <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="text-primary hover:underline">{{ $phone }}</a></p>
                    <p class="mt-1 text-body-md text-on-surface-variant">Kemitraan: <a href="tel:{{ preg_replace('/[^0-9+]/', '', $partnershipPhone) }}" class="text-primary hover:underline">{{ $partnershipPhone }}</a></p>
                </div>
                <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-md bg-primary-container text-primary">
                        <i data-lucide="mail" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <h2 class="mt-4 font-headline text-title-md text-secondary">Alamat Email</h2>
                    <p class="mt-2 break-all text-body-md text-on-surface-variant"><a href="mailto:{{ $email }}" class="text-primary hover:underline">{{ $email }}</a></p>
                    <p class="mt-1 break-all text-body-md text-on-surface-variant"><a href="mailto:{{ $partnershipEmail }}" class="text-primary hover:underline">{{ $partnershipEmail }}</a></p>
                </div>
                <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-md bg-primary-container text-primary">
                        <i data-lucide="clock" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <h2 class="mt-4 font-headline text-title-md text-secondary">Jam Layanan</h2>
                    <p class="mt-2 text-body-md text-on-surface-variant">{{ $profile->office_hours ?? 'Senin–Jumat, 08.00–16.00 WIB' }}</p>
                    <p class="mt-1 text-body-md text-on-surface-variant">Sabtu: 08.00–12.00 WIB</p>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-gutter-xl">
                {{-- Lokasi Kampus --}}
                <div class="lg:col-span-7">
                    <div class="overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-sm">
                        <img src="{{ asset('storage/seed/campus-contact.jpg') }}" alt="Suasana kawasan kampus Politeknik Cipta Teknologi di Jakarta Selatan" class="h-64 w-full object-cover lg:h-80">
                        <div class="p-5 lg:p-6">
                            <p class="text-label-md uppercase tracking-wider text-primary">Lokasi Kampus</p>
                            <h2 class="mt-1.5 font-headline text-headline-sm text-secondary">{{ $profile->map_label ?? 'Kawasan Pendidikan Terpadu Jakarta Selatan' }}</h2>
                            @if ($profile->map_latitude || $profile->map_longitude)
                                <p class="mt-1 flex items-center gap-1.5 text-body-sm tabular-nums text-on-surface-variant">
                                    <i data-lucide="map" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    {{ $profile->map_latitude }} &bull; {{ $profile->map_longitude }}
                                </p>
                            @endif
                            <p class="mt-3 text-body-md text-on-surface-variant">Kampus Politeknik Cipta Teknologi berlokasi strategis di koridor Jakarta Selatan dengan akses langsung menuju jalur transportasi publik dan kawasan perkantoran teknologi.</p>

                            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div class="flex items-start gap-3 rounded-md bg-background p-4">
                                    <i data-lucide="train-front" class="mt-0.5 h-5 w-5 shrink-0 text-primary" aria-hidden="true"></i>
                                    <div>
                                        <p class="text-title-sm text-secondary">Akses KRL Commuter Line</p>
                                        <p class="mt-0.5 text-body-sm text-on-surface-variant">10 menit dari Stasiun Pasar Minggu</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3 rounded-md bg-background p-4">
                                    <i data-lucide="bus" class="mt-0.5 h-5 w-5 shrink-0 text-primary" aria-hidden="true"></i>
                                    <div>
                                        <p class="text-title-sm text-secondary">Halte TransJakarta</p>
                                        <p class="mt-0.5 text-body-sm text-on-surface-variant">Koridor 6 &mdash; Halte Teknologi Raya</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Direktori Layanan & Media Sosial --}}
                <div class="space-y-6 lg:col-span-5">
                    <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm lg:p-6">
                        <h2 class="font-headline text-title-lg text-secondary">Direktori Unit Layanan</h2>
                        <ul class="mt-4 space-y-4">
                            @foreach ($services as $service)
                                <li class="flex items-start gap-3">
                                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-primary-container text-primary">
                                        <i data-lucide="{{ $service['icon'] }}" class="h-4 w-4" aria-hidden="true"></i>
                                    </span>
                                    <div>
                                        <p class="text-title-sm text-secondary">{{ $service['name'] }}</p>
                                        <p class="mt-0.5 break-words text-body-sm text-on-surface-variant">{{ $service['contact'] }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="rounded-lg bg-secondary p-5 text-on-secondary shadow-sm lg:p-6">
                        <h2 class="font-headline text-title-lg text-white">Media Sosial Resmi</h2>
                        <p class="mt-2 text-body-md text-secondary-container">Ikuti pembaruan kegiatan kampus, seminar industri, dan informasi kemahasiswaan melalui kanal resmi kami.</p>
                        <ul class="mt-4 space-y-3 text-body-md">
                            <li class="flex items-center gap-3">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-white/10"><i data-lucide="camera" class="h-4 w-4 text-white" aria-hidden="true"></i></span>
                                <div>
                                    <p class="text-label-md text-white">Instagram</p>
                                    <p class="text-secondary-container">{{ $profile->instagram ?? '@politeknikciptatek' }}</p>
                                </div>
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-white/10"><i data-lucide="globe" class="h-4 w-4 text-white" aria-hidden="true"></i></span>
                                <div>
                                    <p class="text-label-md text-white">LinkedIn</p>
                                    <p class="text-secondary-container">{{ $profile->linkedin ?? 'Politeknik Cipta Teknologi' }}</p>
                                </div>
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-white/10"><i data-lucide="play-circle" class="h-4 w-4 text-white" aria-hidden="true"></i></span>
                                <div>
                                    <p class="text-label-md text-white">YouTube</p>
                                    <p class="text-secondary-container">{{ $profile->youtube ?? 'PCT Official Channel' }}</p>
                                </div>
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-white/10"><i data-lucide="globe" class="h-4 w-4 text-white" aria-hidden="true"></i></span>
                                <div>
                                    <p class="text-label-md text-white">Portal Resmi</p>
                                    <p class="text-secondary-container">{{ $profile->website ?? 'politeknikciptatek.ac.id' }}</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
