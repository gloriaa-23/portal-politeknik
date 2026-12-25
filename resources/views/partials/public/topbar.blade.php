@php($barProfile = $siteProfile ?? \App\Models\InstitutionProfile::current())
<div class="hidden bg-secondary text-on-secondary border-b border-outline-variant lg:block">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-gutter-md px-gutter-lg py-2">
        <div class="flex items-center gap-gutter-lg">
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', (string) ($barProfile->phone ?? '')) }}" class="inline-flex items-center gap-1.5 text-body-sm hover:underline">
                <i data-lucide="phone" class="h-3.5 w-3.5" aria-hidden="true"></i>
                <span class="tabular-nums">{{ $barProfile->phone ?? '(021) 5890-4412' }}</span>
            </a>
            <a href="mailto:{{ $barProfile->email ?? 'info@politeknikciptateknologi.ac.id' }}" class="inline-flex items-center gap-1.5 text-body-sm hover:underline">
                <i data-lucide="mail" class="h-3.5 w-3.5" aria-hidden="true"></i>
                <span>{{ $barProfile->email ?? 'info@politeknikciptateknologi.ac.id' }}</span>
            </a>
            <span class="inline-flex items-center gap-1.5 text-body-sm">
                <i data-lucide="clock" class="h-3.5 w-3.5" aria-hidden="true"></i>
                <span>{{ $barProfile->office_hours ?? 'Senin–Jumat, 08.00–16.00 WIB' }}</span>
            </span>
        </div>
        <div class="flex items-center gap-gutter-md">
            <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-1.5 text-label-md text-on-secondary hover:underline">
                <i data-lucide="shield-check" class="h-3.5 w-3.5" aria-hidden="true"></i>
                <span>Portal Administrator</span>
            </a>
        </div>
    </div>
</div>
