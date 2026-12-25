@php
    $navProfile = $siteProfile ?? \App\Models\InstitutionProfile::current();
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'route' => 'profile', 'active' => request()->routeIs('profile')],
        ['label' => 'Program Studi', 'route' => 'study-programs.index', 'active' => request()->routeIs('study-programs.*')],
        ['label' => 'Mitra Industri', 'route' => 'partners.index', 'active' => request()->routeIs('partners.*')],
        ['label' => 'Lowongan Magang', 'route' => 'internships.index', 'active' => request()->routeIs('internships.*')],
        ['label' => 'Berita & Pengumuman', 'route' => 'news.index', 'active' => request()->routeIs('news.*') || request()->routeIs('announcements.*')],
        ['label' => 'Fasilitas', 'route' => 'facilities.index', 'active' => request()->routeIs('facilities.*')],
        ['label' => 'Kontak', 'route' => 'contact', 'active' => request()->routeIs('contact')],
    ];
@endphp

<header x-data="{ mobileOpen: false }" @keydown.escape.window="mobileOpen = false" class="sticky top-0 z-40 border-b border-outline-variant bg-surface/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-gutter-lg px-gutter-lg py-3.5">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3 rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
            @include('partials.logo-icon', ['size' => 40])
            <span class="flex flex-col">
                <span class="font-headline text-title-md leading-tight text-secondary">{{ $navProfile->institution_name ?? 'Politeknik Cipta Teknologi' }}</span>
                <span class="hidden font-body text-label-sm text-on-surface-variant sm:block">{{ $navProfile->tagline ?? 'Pendidikan Vokasi & Kemitraan Industri' }}</span>
            </span>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden items-center gap-5 lg:flex">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   @if ($item['active']) aria-current="page" @endif
                   class="whitespace-nowrap border-b-2 py-1 text-label-lg transition-colors {{ $item['active'] ? 'border-primary text-primary' : 'border-transparent text-on-surface hover:text-primary' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <button type="button"
                class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-outline-variant text-secondary hover:bg-background focus:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:hidden"
                @click="mobileOpen = ! mobileOpen"
                :aria-expanded="mobileOpen.toString()"
                aria-controls="menu-mobile"
                aria-label="Buka menu navigasi">
            <i data-lucide="menu" x-show="! mobileOpen" class="h-5 w-5" aria-hidden="true"></i>
            <i data-lucide="x" x-show="mobileOpen" x-cloak class="h-5 w-5" aria-hidden="true"></i>
        </button>
    </div>

    <div id="menu-mobile" x-show="mobileOpen" x-cloak x-transition.origin.top class="border-t border-outline-variant bg-surface lg:hidden">
        <nav aria-label="Navigasi Mobile" class="mx-auto flex max-w-7xl flex-col px-gutter-md py-3">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   @if ($item['active']) aria-current="page" @endif
                   class="flex items-center justify-between rounded-md px-3 py-3 text-label-lg transition-colors {{ $item['active'] ? 'bg-primary-container text-primary' : 'text-on-surface hover:bg-background hover:text-primary' }}">
                    <span>{{ $item['label'] }}</span>
                    <i data-lucide="chevron-right" class="h-4 w-4" aria-hidden="true"></i>
                </a>
            @endforeach
            <div class="mt-3 border-t border-outline-variant pt-3">
                <a href="{{ route('admin.login') }}" class="flex items-center gap-2 rounded-md px-3 py-2.5 text-label-md text-secondary hover:bg-background">
                    <i data-lucide="shield-check" class="h-4 w-4" aria-hidden="true"></i>
                    <span>Portal Administrator</span>
                </a>
            </div>
        </nav>
    </div>
</header>
