@extends('layouts.app')

@section('title', 'Pengumuman — Portal Politeknik Cipta Teknologi')
@section('meta_description', 'Pengumuman resmi Politeknik Cipta Teknologi terkait jadwal akademik, pendaftaran magang industri, uji sertifikasi kompetensi, dan beasiswa.')

@section('content')
    @include('partials.page-header', [
        'items' => ['Pengumuman' => null],
        'eyebrow' => 'Informasi Resmi',
        'title' => 'Pengumuman Resmi',
        'description' => 'Informasi resmi terkait jadwal akademik, pendaftaran magang industri, uji sertifikasi kompetensi, dan program beasiswa Politeknik Cipta Teknologi.',
    ])

    <section class="bg-background py-8 lg:py-12">
        <div class="mx-auto max-w-7xl px-gutter-md lg:px-gutter-lg">
            {{-- Kategori --}}
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('announcements.index') }}"
                       class="rounded-full px-3.5 py-1.5 text-label-md transition-colors {{ $category === '' ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface text-on-surface hover:border-primary hover:text-primary' }}">
                        Semua
                    </a>
                    @foreach ($categories as $item)
                        <a href="{{ route('announcements.index', ['kategori' => $item]) }}"
                           class="rounded-full px-3.5 py-1.5 text-label-md transition-colors {{ $category === $item ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface text-on-surface hover:border-primary hover:text-primary' }}">
                            {{ $item }}
                        </a>
                    @endforeach
                </div>
                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1.5 self-start text-label-lg text-primary hover:underline lg:self-auto">
                    Lihat Berita Kampus
                    <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                </a>
            </div>

            <p class="mt-5 flex items-center gap-2 text-body-md text-on-surface-variant">
                <i data-lucide="megaphone" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                {{ $announcements->total() }} pengumuman resmi
            </p>

            @if ($announcements->count() > 0)
                <div class="mt-5 grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-gutter-lg">
                    {{-- Daftar Pengumuman --}}
                    <div class="lg:col-span-5">
                        <ul class="space-y-3">
                            @foreach ($announcements as $item)
                                @php($isSelected = $selected && $selected->is($item))
                                <li>
                                    <a href="{{ route('announcements.index', array_filter(['kategori' => $category, 'pengumuman' => $item->slug, 'page' => request('page')])) }}"
                                       @if ($isSelected) aria-current="true" @endif
                                       class="block rounded-lg border p-4 transition-colors {{ $isSelected ? 'border-primary bg-surface ring-1 ring-primary' : 'border-outline-variant bg-surface hover:border-primary' }}">
                                        <div class="flex flex-wrap items-center gap-2 text-body-sm">
                                            <span class="rounded bg-primary-container px-2.5 py-1 text-label-sm text-primary">{{ $item->category }}</span>
                                            <span class="text-on-surface-variant">{{ $item->published_at->translatedFormat('d F Y') }}</span>
                                            @if (! $item->is_active)
                                                <span class="rounded bg-outline-variant px-2 py-0.5 text-label-sm text-on-surface-variant">Tidak Berlaku</span>
                                            @endif
                                        </div>
                                        <h2 class="mt-2 font-headline text-title-md {{ $isSelected ? 'text-primary' : 'text-secondary' }}">{{ $item->title }}</h2>
                                        <p class="mt-1.5 text-body-md text-on-surface-variant">{{ $item->excerpt }}</p>
                                    </a>
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-6">
                            {{ $announcements->links() }}
                        </div>
                    </div>

                    {{-- Detail Pengumuman Terpilih --}}
                    <div class="lg:col-span-7">
                        @if ($selected)
                            <article class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm lg:p-8">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded bg-primary-container px-2.5 py-1 text-label-sm text-primary">{{ $selected->category }}</span>
                                    @if ($selected->is_active)
                                        <span class="badge-open"><span class="h-1.5 w-1.5 rounded-full bg-success" aria-hidden="true"></span>Berlaku</span>
                                    @else
                                        <span class="rounded-full bg-outline-variant px-2.5 py-1 text-label-sm text-on-surface-variant">Tidak Berlaku</span>
                                    @endif
                                </div>

                                <h2 class="mt-4 font-headline text-headline-sm text-secondary">{{ $selected->title }}</h2>

                                <dl class="mt-4 grid grid-cols-1 gap-3 rounded-md bg-background p-4 text-body-md sm:grid-cols-2">
                                    @if ($selected->number)
                                        <div>
                                            <dt class="text-label-sm uppercase tracking-wide text-on-surface-variant">Nomor</dt>
                                            <dd class="mt-0.5 text-title-sm text-secondary">{{ $selected->number }}</dd>
                                        </div>
                                    @endif
                                    <div>
                                        <dt class="text-label-sm uppercase tracking-wide text-on-surface-variant">Tanggal Publikasi</dt>
                                        <dd class="mt-0.5 text-title-sm text-secondary">{{ $selected->published_at->translatedFormat('d F Y') }}</dd>
                                    </div>
                                    @if ($selected->publisher)
                                        <div class="sm:col-span-2">
                                            <dt class="text-label-sm uppercase tracking-wide text-on-surface-variant">Penerbit</dt>
                                            <dd class="mt-0.5 text-title-sm text-secondary">{{ $selected->publisher }}</dd>
                                        </div>
                                    @endif
                                </dl>

                                <div class="mt-6 space-y-4">
                                    @include('partials.article', ['blocks' => $selected->paragraphs()])
                                </div>

                                @if ($selected->attachment)
                                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-md border border-outline-variant bg-background px-4 py-3">
                                        <p class="flex items-center gap-2 text-body-md text-secondary">
                                            <i data-lucide="paperclip" class="h-4 w-4 text-primary" aria-hidden="true"></i>
                                            <span>Lampiran: {{ basename($selected->attachment) }}</span>
                                        </p>
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($selected->attachment) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-label-md text-primary hover:underline">
                                            Unduh Lampiran
                                            <i data-lucide="download" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                @endif

                                <div class="mt-6 flex flex-wrap gap-3 border-t border-outline-variant pt-5">
                                    <a href="{{ route('internships.index') }}" class="btn-primary">
                                        Lihat Lowongan Magang
                                        <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                                    </a>
                                    <a href="{{ route('contact') }}" class="btn-secondary">Hubungi Layanan Informasi</a>
                                </div>
                            </article>
                        @endif
                    </div>
                </div>
            @else
                <div class="mt-5 rounded-lg border border-dashed border-outline-variant bg-surface px-6 py-12 text-center">
                    <i data-lucide="megaphone" class="mx-auto h-10 w-10 text-outline" aria-hidden="true"></i>
                    <h2 class="mt-4 font-headline text-title-lg text-secondary">Belum Ada Pengumuman</h2>
                    <p class="mx-auto mt-2 max-w-lg text-body-md text-on-surface-variant">Belum ada pengumuman resmi untuk kategori yang dipilih.</p>
                    <a href="{{ route('announcements.index') }}" class="btn-primary mt-5">Lihat Semua Pengumuman</a>
                </div>
            @endif
        </div>
    </section>
@endsection
