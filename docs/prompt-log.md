# Prompt Log — Portal Politeknik Cipta Teknologi

Catatan kronologis permintaan pengembangan dan hasil implementasinya.

## 2026-12-25 — Audit dan perbaikan konsistensi routing, controller, dan Blade

**Permintaan:** Melakukan audit menyeluruh dan memperbaiki seluruh inkonsistensi routing, controller, dan Blade view. Error aktif saat itu: `View [admin.program-studi.index] not found`; error sebelumnya: `Route [admin.news.edit] not defined`.

**Akar masalah yang ditemukan:**
1. Nama route administrator di `routes/web.php` memakai bahasa Indonesia (`admin.berita.*`, `admin.pengumuman.*`, `admin.fasilitas.*`, `admin.mitra-industri.*`, `admin.lowongan-magang.*`, `admin.program-studi.*`), sedangkan controller, dashboard, dan sidebar masih merujuk nama berbahasa Inggris (`admin.news.*`, `admin.announcements.*`, `admin.facilities.*`, `admin.partners.*`, `admin.internships.*`, `admin.study-programs.*`).
2. Sebagian besar view administrator belum dibuat.
3. Folder view administrator memakai nama Inggris (`admin/news`, `admin/announcements`, `admin/facilities`, `admin/partners`, `admin/internships`, `admin/study-programs`), tidak sesuai dengan nama view yang dipanggil controller (`admin.berita.*`, `admin.pengumuman.*`, `admin.fasilitas.*`, `admin.mitra-industri.*`, `admin.lowongan-magang.*`, `admin.program-studi.*`).
4. `StudyProgramRequest` dan `InternshipRequest` memproses field turunan (`competencies`, `career_prospects`, `supporting_facilities`, `benefits`) di `prepareForValidation()`, tetapi field tersebut tidak memiliki aturan validasi sehingga tidak ikut dalam `validated()` dan tidak tersimpan ke database.
5. `welcome.blade.php` bawaan Laravel merujuk `route('login')` dan `route('register')` yang tidak terdaftar.

**Perbaikan yang dilakukan:**
- Mengganti seluruh referensi nama route berbahasa Inggris menjadi nama Indonesia sesuai `routes/web.php` (controller, dashboard, sidebar, dan view).
- Membuat seluruh view administrator yang belum ada: profil institusi, program studi, mitra industri, lowongan magang, berita, pengumuman, dan fasilitas (index, create/edit, form parsial), serta komponen `partials/admin/delete-dialog` dan `partials/admin/image-field`.
- Menyelaraskan nama folder view administrator dengan nama view yang dipanggil controller: `admin/berita`, `admin/pengumuman`, `admin/fasilitas`, `admin/mitra-industri`, `admin/lowongan-magang`, `admin/program-studi`.
- Menambahkan aturan validasi `array` untuk field turunan pada `StudyProgramRequest` dan `InternshipRequest` agar data kompetensi, peluang karier, fasilitas pendukung, dan manfaat magang tersimpan.
- Menghapus `resources/views/welcome.blade.php` yang tidak terpakai dan merujuk route tidak terdaftar.
- Menambahkan `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD` (nilai dummy) pada `.env.example` dan `phpunit.xml`; `.env` lokal tidak diubah.
- Menambahkan pengujian fitur: `PublicSiteTest`, `AdminAuthTest`, `AdminCrudTest`, `RouteIntegrityTest`, dan memperbarui `ExampleTest`.

**Verifikasi yang dijalankan (PHP 8.4.1 Laragon):**
- `php artisan route:clear`, `view:clear`, `config:clear` — berhasil.
- `php artisan route:list` — 57 route terdaftar (54 route aplikasi + 3 route bawaan framework).
- `php artisan view:cache` — seluruh template Blade berhasil dikompilasi.
- `php artisan migrate:status` — seluruh 13 migrasi berstatus `Ran`; database pengembangan tidak di-reset.
- `php artisan test` — 28 tes lulus, 389 assertion (database uji SQLite in-memory, tidak menyentuh data pengembangan).
- `npm run build` — berhasil (Vite 1.45 detik).
- Audit skrip view/route: seluruh `view()`, `@extends`, `@include`, dan `route()` yang dirujuk controller/view terverifikasi ada.
- Smoke test HTTP terhadap database MySQL pengembangan: 31 halaman publik dan administrator (termasuk halaman detail dan edit) mengembalikan HTTP 200.

**Catatan:** Pengujian CRUD dijalankan pada database SQLite in-memory melalui `RefreshDatabase`; data pengembangan di MySQL tidak diubah atau dihapus.
