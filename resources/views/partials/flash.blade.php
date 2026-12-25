<div class="pointer-events-none fixed inset-x-4 top-4 z-50 flex flex-col items-end gap-2 sm:left-auto sm:right-6 sm:max-w-md">
    @if (session('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 6000)" x-show="show" x-cloak x-transition.opacity.duration.300ms
             role="status"
             class="pointer-events-auto flex w-full items-start gap-3 rounded-lg border border-success/30 bg-surface p-4 shadow-lg">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-success-container text-on-success-container">
                <i data-lucide="check-circle-2" class="h-4 w-4" aria-hidden="true"></i>
            </span>
            <p class="flex-1 text-body-md text-on-surface">{{ session('success') }}</p>
            <button type="button" @click="show = false" class="rounded p-1 text-on-surface-variant hover:bg-background" aria-label="Tutup notifikasi">
                <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div x-data="{ show: true }" x-show="show" x-cloak x-transition.opacity.duration.300ms
             role="alert"
             class="pointer-events-auto flex w-full items-start gap-3 rounded-lg border border-error/30 bg-surface p-4 shadow-lg">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-error-container text-on-error-container">
                <i data-lucide="alert-triangle" class="h-4 w-4" aria-hidden="true"></i>
            </span>
            <p class="flex-1 text-body-md text-on-surface">{{ session('error') }}</p>
            <button type="button" @click="show = false" class="rounded p-1 text-on-surface-variant hover:bg-background" aria-label="Tutup notifikasi">
                <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
            </button>
        </div>
    @endif
</div>
