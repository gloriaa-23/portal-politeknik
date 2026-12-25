{{--
    Tombol hapus dengan dialog konfirmasi Alpine.js.
    Parameter: $action (URL aksi DELETE), $title (nama data), $message (opsional), $label (opsional), $showLabel (opsional).
--}}
<div x-data="{ open: false }" class="inline-flex" @keydown.escape.window="open = false">
    <button type="button" @click="open = true"
            class="inline-flex items-center gap-1.5 rounded-md border border-error/30 px-3 py-1.5 text-label-md text-error transition-colors hover:bg-error-container focus:outline-none focus-visible:ring-2 focus-visible:ring-error"
            :aria-label="'Hapus ' + @js($title)"
            aria-haspopup="dialog">
        <i data-lucide="trash-2" class="h-3.5 w-3.5" aria-hidden="true"></i>
        @if (! empty($showLabel))
            <span>{{ $label ?? 'Hapus' }}</span>
        @endif
    </button>

    <div x-show="open" x-cloak x-transition.opacity.duration.150ms
         class="fixed inset-0 z-50 flex items-center justify-center bg-secondary/60 p-4"
         role="dialog" aria-modal="true" aria-label="Konfirmasi hapus"
         @click.self="open = false">
        <div class="w-full max-w-md rounded-lg border border-outline-variant bg-surface p-5 shadow-xl sm:p-6">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-error-container text-on-error-container">
                    <i data-lucide="alert-triangle" class="h-5 w-5" aria-hidden="true"></i>
                </span>
                <div class="min-w-0">
                    <h2 class="font-headline text-title-lg text-secondary">Konfirmasi Hapus</h2>
                    <p class="mt-1.5 break-words text-body-md text-on-surface-variant">
                        {{ $message ?? 'Apakah Anda yakin ingin menghapus "' . $title . '"? Tindakan ini tidak dapat dibatalkan.' }}
                    </p>
                </div>
            </div>
            <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button type="button" @click="open = false" class="btn-secondary">Batal</button>
                <form method="POST" action="{{ $action }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger w-full sm:w-auto">
                        <i data-lucide="trash-2" class="h-4 w-4" aria-hidden="true"></i>
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
