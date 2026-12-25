@php
    $adminLinks = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'layout-dashboard', 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Profil Institusi', 'route' => 'admin.profile.edit', 'icon' => 'landmark', 'active' => request()->routeIs('admin.profile.*')],
        ['label' => 'Program Studi', 'route' => 'admin.program-studi.index', 'icon' => 'graduation-cap', 'active' => request()->routeIs('admin.program-studi.*')],
        ['label' => 'Mitra Industri', 'route' => 'admin.mitra-industri.index', 'icon' => 'handshake', 'active' => request()->routeIs('admin.mitra-industri.*')],
        ['label' => 'Lowongan Magang', 'route' => 'admin.lowongan-magang.index', 'icon' => 'briefcase', 'active' => request()->routeIs('admin.lowongan-magang.*')],
        ['label' => 'Berita', 'route' => 'admin.berita.index', 'icon' => 'newspaper', 'active' => request()->routeIs('admin.berita.*')],
        ['label' => 'Pengumuman', 'route' => 'admin.pengumuman.index', 'icon' => 'megaphone', 'active' => request()->routeIs('admin.pengumuman.*')],
        ['label' => 'Fasilitas', 'route' => 'admin.fasilitas.index', 'icon' => 'building-2', 'active' => request()->routeIs('admin.fasilitas.*')],
    ];
@endphp

<aside class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-dark-maroon text-white transition-transform duration-200 ease-out lg:translate-x-0"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       aria-label="Navigasi Administrator">
    <div class="flex items-center gap-3 border-b border-white/10 px-5 py-5">
        @include('partials.logo-icon', ['size' => 36])
        <div class="min-w-0">
            <p class="font-headline text-title-md leading-tight text-white">Politeknik Cipta Teknologi</p>
            <p class="text-label-sm text-white/60">Portal Admin</p>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 py-4">
        <p class="px-3 pb-2 text-label-sm uppercase tracking-wider text-white/45">Menu Utama</p>
        <ul class="space-y-1">
            @foreach ($adminLinks as $link)
                <li>
                    <a href="{{ route($link['route']) }}"
                       @if ($link['active']) aria-current="page" @endif
                       class="flex items-center gap-3 rounded-md px-3 py-2.5 text-label-lg transition-colors {{ $link['active'] ? 'bg-primary text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                        <i data-lucide="{{ $link['icon'] }}" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                        <span>{{ $link['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="border-t border-white/10 p-3">
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 rounded-md px-3 py-2.5 text-label-lg text-white/75 transition-colors hover:bg-white/10 hover:text-white">
                <i data-lucide="log-out" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
