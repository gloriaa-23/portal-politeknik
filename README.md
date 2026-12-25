# Portal Politeknik Cipta Teknologi

Situs resmi institusi **Politeknik Cipta Teknologi** yang dibangun dengan Laravel 13, Blade, Tailwind CSS v4, Alpine.js, dan Vite. Proyek ini mencakup 12 halaman publik, autentikasi administrator, dashboard, CRUD konten, serta modul khusus **Mitra Industri** dan **Lowongan Magang**.

- **Pengembang:** Gloria Ester Silaban (C030325011)
- **Program Studi:** D3 Teknik Informatika — TI-3B
- **Proyek:** Proyek 2 — Modul Khusus Mitra Industri dan Lowongan Magang

## Fitur

### Halaman Publik (tanpa autentikasi)
- Beranda
- Profil Institusi (Sejarah, Sambutan Direktur, Visi & Misi, Nilai, Prestasi)
- Program Studi dan Detail Program Studi
- Mitra Industri (pencarian, filter kategori industri, paginasi)
- Lowongan Magang (pencarian, filter mitra, lokasi, status; badge Tersedia/Ditutup)
- Detail Lowongan Magang (informasi perusahaan, persyaratan, batas lamaran, tautan pendaftaran eksternal, lowongan terkait; tombol daftar dinonaktifkan bila ditutup/kedaluwarsa)
- Berita dan Detail Berita (pencarian, filter kategori, draft tidak tampil di publik)
- Pengumuman (filter kategori, lampiran dokumen)
- Fasilitas (filter kategori)
- Kontak

### Panel Administrator (`/admin`)
- Login/logout dengan session, CSRF, hashing kata sandi, rate limit 5 percobaan/60 detik, dan middleware `admin`.
- Dashboard ringkasan data, lowongan terbaru, aktivitas terbaru, dan aksi cepat.
- Profil Institusi (identitas, kontak, sambutan direktur, visi & misi).
- CRUD Program Studi, Mitra Industri, Lowongan Magang, Berita, Pengumuman, dan Fasilitas.
- Unggah gambar/logo/lampiran dengan validasi tipe dan ukuran, pratinjau gambar, serta dialog konfirmasi hapus (Alpine.js).
- Mitra industri yang masih memiliki lowongan magang tidak dapat dihapus.

## Teknologi
- PHP 8.4, Laravel 13
- Blade Template Engine, Tailwind CSS v4, Alpine.js, Lucide Icons
- Vite
- MySQL (pengembangan lokal), PostgreSQL/Supabase (produksi), SQLite in-memory (pengujian)

## Palet & Tipografi
- Primary: `#A6192E` (Corporate Red)
- Secondary: `#590D19` (Dark Maroon)
- Accent: `#C8102E` (Crimson Red)
- Background: `#F5F6F8`
- Surface: `#FFFFFF`
- Heading: Plus Jakarta Sans; Body: Inter

## Instalasi Lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database pada `.env`, lalu jalankan:

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
npm run build
php artisan serve
```

### Akun Administrator
`AdminUserSeeder` membaca kredensial dari environment:

```dotenv
ADMIN_NAME="Administrator Portal"
ADMIN_EMAIL=admin@politeknikciptateknologi.ac.id
ADMIN_PASSWORD=
```

- Jika `ADMIN_PASSWORD` kosong, seeder membuat kata sandi acak dan menampilkannya sekali di konsol.
- Jangan menuliskan kata sandi asli atau kunci rahasia ke dalam repositori.
- Halaman login: `/admin/login`.

## Pengujian

```bash
php artisan route:clear
php artisan view:clear
php artisan config:clear
php artisan route:list
php artisan view:cache
php artisan test
npm run build
```

Pengujian menggunakan SQLite in-memory (`phpunit.xml`) dengan `RefreshDatabase`, sehingga tidak mengubah database pengembangan. Cakupan pengujian:
- `tests/Feature/PublicSiteTest.php` — seluruh halaman publik, pencarian, filter, detail, dan pembatasan lamaran lowongan ditutup.
- `tests/Feature/AdminAuthTest.php` — redirect tamu, login/logout, penolakan non-admin, validasi kredensial, dan rate limit.
- `tests/Feature/AdminCrudTest.php` — render seluruh halaman admin, pencarian/filter, CRUD dan validasi semua modul, unggah berkas, larangan hapus mitra yang memiliki lowongan, serta pembaruan profil institusi.
- `tests/Feature/RouteIntegrityTest.php` — keberadaan seluruh nama route, tidak ada nama route admin berbahasa Inggris, dan seluruh view yang dirujuk controller tersedia.
- `tests/Feature/ExampleTest.php` — halaman beranda dapat diakses.

## Struktur Penting
- `routes/web.php` — sumber kebenaran nama route (publik dan administrator berbahasa Indonesia).
- `app/Http/Controllers/PublicSite/` — controller halaman publik.
- `app/Http/Controllers/Admin/` — controller panel administrator.
- `app/Http/Requests/Admin/` — validasi form administrator.
- `app/Models/` — model Eloquent dan relasi (`Partner` hasMany `Internship`).
- `resources/views/public/` — halaman publik.
- `resources/views/admin/` — halaman administrator (`berita`, `pengumuman`, `fasilitas`, `mitra-industri`, `lowongan-magang`, `program-studi`, `profile`, `auth`, `dashboard`).
- `resources/views/partials/` — komponen Blade yang dapat digunakan ulang.
- `database/migrations/` dan `database/seeders/` — skema dan data demonstrasi.
- `docs/` — PRD, panduan desain/frontend, dan `prompt-log.md`.

## Keamanan
- Validasi input di sisi server melalui Form Request.
- CSRF protection pada seluruh form.
- Kata sandi di-hash dan akun non-admin ditolak dari area administrator.
- Validasi unggahan: gambar `jpg, jpeg, png, webp` (tanpa SVG); lampiran pengumuman `pdf, doc, docx`.
- URL eksternal divalidasi dengan aturan `url:http,https`.
- Kredensial sensitif hanya disimpan di environment dan tidak di-commit.
