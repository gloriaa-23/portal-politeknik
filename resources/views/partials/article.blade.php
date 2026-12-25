{{-- Menampilkan konten artikel berbasis blok: paragraf, "## Subjudul", "> Kutipan", dan daftar "- poin". --}}
@foreach ($blocks as $block)
    @php
        $block = trim($block);
        $lines = array_values(array_filter(array_map('trim', preg_split('/\R/', $block) ?: []), fn ($line) => $line !== ''));
        $first = $lines[0] ?? '';
    @endphp
    @if ($first === '')
        @continue
    @endif

    @if (str_starts_with($first, '## '))
        <h2 class="mt-8 font-headline text-headline-sm text-secondary first:mt-0">{{ substr($first, 3) }}</h2>
        @php(array_shift($lines))
        @if (count($lines) > 0)
            @php($allList = collect($lines)->every(fn ($line) => str_starts_with($line, '- ')))
            @if ($allList)
                <ul class="mt-3 space-y-2.5">
                    @foreach ($lines as $line)
                        <li class="flex items-start gap-3 text-body-lg text-on-surface-variant">
                            <span class="mt-2.5 h-1.5 w-1.5 shrink-0 rounded-full bg-primary"></span>
                            <span>{{ substr($line, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="mt-3 whitespace-pre-line text-body-lg text-on-surface-variant">{!! nl2br(e(implode("\n", $lines))) !!}</p>
            @endif
        @endif
    @elseif (str_starts_with($first, '> '))
        <blockquote class="my-6 border-l-4 border-primary bg-primary-container/50 px-5 py-4 font-body text-body-lg italic text-secondary">
            {!! nl2br(e(implode("\n", array_map(fn ($line) => ltrim($line, '> '), $lines)))) !!}
        </blockquote>
    @elseif (collect($lines)->every(fn ($line) => str_starts_with($line, '- ')))
        <ul class="space-y-2.5">
            @foreach ($lines as $line)
                <li class="flex items-start gap-3 text-body-lg text-on-surface-variant">
                    <span class="mt-2.5 h-1.5 w-1.5 shrink-0 rounded-full bg-primary"></span>
                    <span>{{ substr($line, 2) }}</span>
                </li>
            @endforeach
        </ul>
    @else
        <p class="whitespace-pre-line text-body-lg text-on-surface-variant">{!! nl2br(e(implode("\n", $lines))) !!}</p>
    @endif
@endforeach
