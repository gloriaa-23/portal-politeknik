<header class="sticky top-0 z-20 border-b border-outline-variant bg-surface">
    <div class="flex items-center justify-between gap-gutter-md px-gutter-md py-3 lg:px-gutter-xl">
        <div class="flex min-w-0 items-center gap-3">
            <button type="button"
                    class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-outline-variant text-secondary hover:bg-background focus:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:hidden"
                    @click="sidebarOpen = true"
                    aria-label="Buka menu admin">
                <i data-lucide="menu" class="h-5 w-5" aria-hidden="true"></i>
            </button>
            <div class="min-w-0">
                <p class="text-label-sm uppercase tracking-wider text-on-surface-variant">Portal Admin</p>
                <p class="truncate font-headline text-title-lg text-secondary">@yield('page-title', 'Dashboard')</p>
            </div>
        </div>

        <div class="flex shrink-0 items-center gap-3">
            <a href="{{ route('home') }}" target="_blank" rel="noopener"
               class="hidden items-center gap-2 rounded-md border border-outline-variant px-3.5 py-2 text-label-md text-on-surface transition-colors hover:border-primary hover:text-primary sm:inline-flex">
                <span>Lihat Situs Publik</span>
                <i data-lucide="external-link" class="h-4 w-4" aria-hidden="true"></i>
            </a>
            <div class="flex items-center gap-2.5 rounded-md border border-outline-variant bg-surface px-2.5 py-1.5">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary text-label-md text-on-primary">{{ auth()->user()?->initials() ?? 'A' }}</span>
                <div class="hidden text-left leading-tight sm:block">
                    <p class="max-w-44 truncate text-label-lg text-secondary">{{ auth()->user()?->name ?? 'Administrator' }}</p>
                    <p class="text-body-sm text-on-surface-variant">Administrator Utama</p>
                </div>
            </div>
        </div>
    </div>
</header>
