<section class="border-b border-outline-variant bg-background">
    <div class="mx-auto max-w-7xl px-gutter-md py-8 lg:px-gutter-lg lg:py-10">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-body-sm text-on-surface-variant">
            <a href="{{ route('home') }}" class="transition-colors hover:text-primary">Beranda</a>
            @foreach ($items as $label => $url)
                <i data-lucide="chevron-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                @if ($url && ! $loop->last)
                    <a href="{{ $url }}" class="transition-colors hover:text-primary">{{ $label }}</a>
                @else
                    <span class="text-on-surface" aria-current="page">{{ $label }}</span>
                @endif
            @endforeach
        </nav>

        <div class="mt-5 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-3xl">
                @isset($eyebrow)
                    <p class="text-label-md uppercase tracking-wider text-primary">{{ $eyebrow }}</p>
                @endisset
                <h1 class="mt-1.5 font-headline text-headline-lg-mobile text-secondary lg:text-headline-lg">{{ $title }}</h1>
                @isset($description)
                    <p class="mt-3 text-body-lg text-on-surface-variant">{{ $description }}</p>
                @endisset
            </div>
            @isset($actions)
                <div class="flex flex-wrap items-center gap-3">{{ $actions }}</div>
            @endisset
        </div>
    </div>
</section>
