<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Politeknik Cipta Teknologi')</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Politeknik Cipta Teknologi — pendidikan vokasi, kemitraan industri, dan lowongan magang mahasiswa.')">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="flex min-h-screen flex-col bg-surface font-body text-on-surface antialiased">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-primary focus:px-4 focus:py-2 focus:text-white">
        Lewati ke konten utama
    </a>

    @include('partials.public.topbar')
    @include('partials.public.navbar')

    <main id="konten-utama" class="flex-1">
        @yield('content')
    </main>

    @include('partials.public.footer')
    @include('partials.flash')

    @stack('scripts')
</body>
</html>
