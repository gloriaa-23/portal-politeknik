@php
    $footerProfile = $siteProfile ?? \App\Models\InstitutionProfile::current();
    $year = date('Y');
@endphp
<footer class="bg-dark-maroon text-white">
    <div class="mx-auto max-w-7xl px-gutter-lg py-12">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <div class="flex items-start gap-3">
                    @include('partials.logo-icon', ['size' => 40])
                    <div>
                        <p class="font-headline text-title-lg text-white">{{ $footerProfile->institution_name ?? 'Politeknik Cipta Teknologi' }}</p>
                        <p class="mt-0.5 text-body-sm text-white/70">Membangun Generasi Kompeten dan Siap Industri</p>
                    </div>
                </div>
                <address class="mt-5 space-y-2.5 text-body-md not-italic text-white/80">
                    <p class="flex items-start gap-2.5">
                        <i data-lucide="map-pin" class="mt-1 h-4 w-4 shrink-0 text-white/60" aria-hidden="true"></i>
                        <span>{{ $footerProfile->address ?? 'Jl. Teknologi Raya No. 88, Kawasan Pendidikan Terpadu, Jakarta Selatan 12540, Indonesia.' }}</span>
                    </p>
                    <p class="flex items-center gap-2.5">
                        <i data-lucide="phone" class="h-4 w-4 shrink-0 text-white/60" aria-hidden="true"></i>
                        <span>Telepon: {{ $footerProfile->phone ?? '(021) 5890-4412' }}</span>
                    </p>
                    <p class="flex items-center gap-2.5">
                        <i data-lucide="mail" class="h-4 w-4 shrink-0 text-white/60" aria-hidden="true"></i>
                        <span>Email: {{ $footerProfile->email ?? 'info@politeknikciptateknologi.ac.id' }}</span>
                    </p>
                    <p class="flex items-center gap-2.5">
                        <i data-lucide="clock" class="h-4 w-4 shrink-0 text-white/60" aria-hidden="true"></i>
                        <span>Jam Layanan: {{ $footerProfile->office_hours ?? 'Senin–Jumat, 08.00–16.00 WIB' }}</span>
                    </p>
                </address>
            </div>

            <div class="lg:col-span-3">
                <h2 class="font-headline text-title-md text-white">Navigasi Utama</h2>
                <ul class="mt-4 space-y-2.5 text-body-md">
                    <li><a href="{{ route('home') }}" class="text-white/75 transition-colors hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('profile') }}" class="text-white/75 transition-colors hover:text-white">Profil Institusi</a></li>
                    <li><a href="{{ route('study-programs.index') }}" class="text-white/75 transition-colors hover:text-white">Program Studi</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="text-white/75 transition-colors hover:text-white">Fasilitas Kampus</a></li>
                    <li><a href="{{ route('contact') }}" class="text-white/75 transition-colors hover:text-white">Kontak & Lokasi</a></li>
                </ul>
            </div>

            <div class="lg:col-span-4">
                <h2 class="font-headline text-title-md text-white">Kemitraan & Informasi</h2>
                <ul class="mt-4 space-y-2.5 text-body-md">
                    <li><a href="{{ route('partners.index') }}" class="text-white/75 transition-colors hover:text-white">Direktori Mitra Industri</a></li>
                    <li><a href="{{ route('internships.index') }}" class="text-white/75 transition-colors hover:text-white">Lowongan Magang Terbaru</a></li>
                    <li><a href="{{ route('news.index') }}" class="text-white/75 transition-colors hover:text-white">Berita Kampus</a></li>
                    <li><a href="{{ route('announcements.index') }}" class="text-white/75 transition-colors hover:text-white">Pengumuman Resmi</a></li>
                    <li><a href="{{ route('admin.login') }}" class="text-white/75 transition-colors hover:text-white">Login Administrator</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="border-t border-white/15">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-gutter-lg py-5 text-body-sm text-white/65 sm:flex-row">
            <p>&copy; {{ $year }} {{ $footerProfile->institution_name ?? 'Politeknik Cipta Teknologi' }}. Seluruh hak cipta dilindungi.</p>
            <p>Portal Resmi Pendidikan Vokasi &amp; Kemitraan Industri</p>
        </div>
    </div>
</footer>
