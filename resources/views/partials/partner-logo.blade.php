@if ($partner->logoUrl())
    <img src="{{ $partner->logoUrl() }}" alt="Logo {{ $partner->name }}" class="h-full w-full object-contain" loading="lazy">
@else
    <span class="font-headline text-title-lg font-bold text-primary" aria-hidden="true">{{ $partner->initials() }}</span>
@endif
