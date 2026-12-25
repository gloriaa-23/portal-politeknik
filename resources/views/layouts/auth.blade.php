<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Login Admin') — Portal Politeknik Cipta Teknologi</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background font-body text-on-surface antialiased">
    <div class="flex min-h-screen flex-col lg:flex-row">
        <aside class="relative hidden flex-col justify-between overflow-hidden bg-dark-maroon px-12 py-12 text-white lg:flex lg:w-5/12">
            <div>
                <div class="flex items-center gap-3">
                    @include('partials.logo-icon', ['size' => 44])
                    <div>
                        <p class="font-headline text-title-lg leading-tight">Politeknik Cipta Teknologi</p>
                        <p class="text-body-sm text-white/65">Portal Administrasi Resmi</p>
                    </div>
                </div>
                <h1 class="mt-16 max-w-md font-display text-display-lg text-white">Pusat Kendali Portal Akademik &amp; Kemitraan Industri</h1>
                <p class="mt-5 max-w-md text-body-lg text-white/75">Kelola profil institusi, program studi, mitra industri, lowongan magang, berita, pengumuman, dan fasilitas kampus dari satu panel terpadu.</p>
            </div>
            <div class="space-y-3 text-body-md text-white/70">
                <p class="flex items-center gap-2.5"><i data-lucide="shield-check" class="h-4 w-4" aria-hidden="true"></i> Akses terbatas untuk pengelola resmi</p>
                <p class="flex items-center gap-2.5"><i data-lucide="lock" class="h-4 w-4" aria-hidden="true"></i> Sesi terenkripsi dan dilindungi CSRF</p>
            </div>
        </aside>

        <main class="flex flex-1 items-center justify-center px-gutter-md py-10 sm:px-gutter-xl">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 inline-flex items-center gap-2 text-label-md text-on-surface-variant transition-colors hover:text-primary">
                    <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i>
                    <span>Kembali ke Beranda</span>
                </a>

                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    @include('partials.logo-icon', ['size' => 40])
                    <div>
                        <p class="font-headline text-title-md leading-tight text-secondary">Politeknik Cipta Teknologi</p>
                        <p class="text-body-sm text-on-surface-variant">Portal Administrasi Resmi</p>
                    </div>
                </div>

                @yield('content')

                <p class="mt-8 text-center text-body-sm text-on-surface-variant">
                    &copy; {{ date('Y') }} Politeknik Cipta Teknologi. Sistem Informasi Manajemen Portal.
                </p>
            </div>
        </main>
    </div>
</body>
</html>
