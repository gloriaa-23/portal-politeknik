<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard Admin') — Admin PCT</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-background font-body text-on-surface antialiased" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    <a href="#admin-content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-primary focus:px-4 focus:py-2 focus:text-white">
        Lewati ke konten utama
    </a>

    <div x-show="sidebarOpen" x-cloak x-transition.opacity.duration.200ms class="fixed inset-0 z-30 bg-secondary/60 lg:hidden" @click="sidebarOpen = false" aria-hidden="true"></div>

    @include('partials.admin.sidebar')

    <div class="flex min-h-screen flex-col lg:pl-64">
        @include('partials.admin.topbar')

        <main id="admin-content" class="flex-1 px-gutter-md py-6 lg:px-gutter-xl">
            @yield('content')
        </main>
    </div>

    @include('partials.flash')
    @stack('scripts')
</body>
</html>
