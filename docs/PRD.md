# Product Requirements Document (PRD)
## Portal Politeknik Cipta Teknologi

## 1. Identitas Proyek
- Nama: Gloria Ester Silaban
- NIM: C030325011
- Kelas: TI-3B
- Program Studi: D3 Teknik Informatika
- Mata Kuliah: Interaksi Manusia dan Komputer
- Dosen Pengampu: Arifin Noor Asyikin
- Nomor Absen: 2
- Nomor Project: 2
- Institusi: Politeknik
- Modul Khusus: Mitra Industri dan Lowongan Magang

## 2. Latar Belakang
Politeknik Cipta Teknologi merupakan institusi pendidikan vokasi yang berfokus pada pengembangan keterampilan mahasiswa sesuai kebutuhan dunia industri. Portal website ini dirancang sebagai media informasi institusi sekaligus sarana untuk membantu mahasiswa memperoleh informasi mengenai mitra industri dan kesempatan magang.

## 3. Tujuan
- Menyediakan informasi institusi secara terpusat.
- Memudahkan mahasiswa mencari informasi lowongan magang.
- Menampilkan informasi kerja sama dengan mitra industri.
- Membangun website yang responsif dan mudah digunakan.
- Memudahkan administrator dalam mengelola informasi website.

## 4. Target Pengguna
- Calon mahasiswa.
- Mahasiswa aktif.
- Dosen dan tenaga kependidikan.
- Perusahaan mitra industri.
- Masyarakat umum.
- Administrator.

## 5. User Persona

### Persona 1: Mahasiswa Aktif
- Nama: Maria
- Usia: 20 tahun
- Kebutuhan: Informasi lowongan magang sesuai bidang keahlian.
- Permasalahan: Informasi magang tersebar di berbagai platform.
- Tujuan: Menemukan lowongan magang secara cepat dan mudah.

### Persona 2: Calon Mahasiswa
- Nama: Daniel
- Usia: 18 tahun
- Kebutuhan: Informasi program studi, fasilitas, dan mitra industri.
- Permasalahan: Kesulitan mendapatkan informasi institusi secara lengkap.
- Tujuan: Menentukan pilihan perguruan tinggi yang sesuai.

## 6. Kebutuhan Fungsional

### 6.1 Halaman Publik

| No | Fitur | Deskripsi |
|---|---|---|
| 1 | Beranda | Hero, sambutan direktur, dan informasi utama institusi. |
| 2 | Profil | Sejarah, visi, dan misi politeknik. |
| 3 | Program Studi | Daftar dan detail program studi. |
| 4 | Berita | Informasi kegiatan terbaru institusi. |
| 5 | Pengumuman | Informasi penting bagi mahasiswa. |
| 6 | Fasilitas | Informasi fasilitas pendidikan. |
| 7 | Mitra Industri | Daftar perusahaan yang bekerja sama dengan politeknik. |
| 8 | Lowongan Magang | Daftar kesempatan magang bagi mahasiswa. |
| 9 | Kontak | Alamat, email, dan nomor telepon institusi. |
| 10 | Footer | Navigasi tambahan dan media sosial. |

### 6.2 Modul Mitra Industri
- Menampilkan daftar perusahaan mitra.
- Menampilkan logo dan nama perusahaan.
- Menampilkan bidang industri.
- Menampilkan lokasi perusahaan.
- Menampilkan deskripsi kerja sama.
- Menampilkan tautan website perusahaan.
- Menyediakan fitur pencarian mitra industri.

### 6.3 Modul Lowongan Magang
- Menampilkan daftar lowongan magang.
- Menampilkan nama perusahaan penyedia magang.
- Menampilkan posisi dan lokasi magang.
- Menampilkan deskripsi dan persyaratan magang.
- Menampilkan durasi dan batas pendaftaran.
- Menampilkan status lowongan tersedia atau ditutup.
- Menyediakan pencarian dan filter lowongan.
- Menyediakan tautan pendaftaran magang.

### 6.4 Halaman Administrator
- Login dan logout administrator.
- Dashboard ringkasan data.
- Mengelola profil institusi.
- CRUD program studi.
- CRUD berita.
- CRUD pengumuman.
- CRUD fasilitas.
- CRUD mitra industri.
- CRUD lowongan magang.

## 7. Hak Akses

| Fitur | Pengunjung | Admin |
|---|---|---|
| Mengakses halaman publik | Ya | Ya |
| Melihat mitra industri | Ya | Ya |
| Melihat lowongan magang | Ya | Ya |
| Menggunakan pencarian dan filter | Ya | Ya |
| Mengakses dashboard admin | Tidak | Ya |
| Menambah data | Tidak | Ya |
| Mengubah data | Tidak | Ya |
| Menghapus data | Tidak | Ya |

## 8. Kebutuhan Data

| Tabel | Keterangan |
|---|---|
| users | Menyimpan akun administrator. |
| institution_profiles | Menyimpan profil institusi. |
| study_programs | Menyimpan informasi program studi. |
| news | Menyimpan berita institusi. |
| announcements | Menyimpan pengumuman. |
| facilities | Menyimpan informasi fasilitas. |
| partners | Menyimpan data mitra industri. |
| internships | Menyimpan data lowongan magang. |

### 8.1 Data Mitra Industri (partners)
- id
- name
- logo
- industry
- location
- description
- website
- created_at
- updated_at

### 8.2 Data Lowongan Magang (internships)
- id
- partner_id
- title
- description
- requirements
- location
- duration
- deadline
- status
- application_url
- created_at
- updated_at

### 8.3 Relasi Data
Tabel partners dan internships memiliki relasi One-to-Many (1:N). Satu mitra industri dapat menyediakan banyak lowongan magang, sedangkan satu lowongan magang hanya terhubung dengan satu mitra industri.

## 9. Kebutuhan Nonfungsional
- Website responsif pada lebar 360 px dan 1366 px.
- Navigasi sederhana dan mudah dipahami.
- Tampilan konsisten pada seluruh halaman.
- Menggunakan validasi pada setiap form.
- Halaman administrator dilindungi autentikasi dan otorisasi.
- Website dapat diakses secara online.
- API key, password, dan file .env tidak diunggah ke GitHub.

## 10. Design System

### Warna
- Primary: #A6192E (Corporate Red)
- Secondary: #590D19 (Dark Maroon)
- Accent: #C8102E (Crimson Red)
- Background: #F5F6F8 (Light Gray)
- Surface: #FFFFFF (White)

### Tipografi
- Heading: Plus Jakarta Sans
- Body: Inter

### Komponen Antarmuka
- Sticky navbar.
- Hero section.
- Card.
- Button.
- Search bar.
- Filter.
- Status badge.
- Data table.
- Form.
- Sidebar administrator.
- Footer.

### Konsep Desain
Menggunakan konsep Corporate Academic Design yang formal, profesional, modern, dan elegan. Warna merah menjadi identitas utama institusi, sedangkan warna maroon memberikan kesan akademis dan berwibawa.

Warna putih digunakan sebagai background utama agar tampilan tetap bersih dan nyaman dibaca. Warna maroon digunakan pada footer, sidebar administrator, dan heading.

Desain menggunakan foto kampus, laboratorium, mahasiswa, serta lingkungan industri yang realistis. Mengutamakan konsistensi tata letak, hierarki visual, dan kemudahan navigasi tanpa gradient atau dekorasi berlebihan.

### Responsive Design
- Desktop: 1366 px.
- Mobile: 360 px.
- Navigasi mobile menggunakan hamburger menu.
- Layout menyesuaikan ukuran layar.
- Tidak terdapat horizontal overflow.

### Warna
- Primary: #A6192E (Corporate Red)
- Secondary: #14283F (Dark Navy)
- Accent: #C8102E (Crimson Red)
- Background: #F5F6F8 (Light Gray)
- Surface: #FFFFFF (White)

### Tipografi
- Heading: Plus Jakarta Sans
- Body: Inter

### Komponen Antarmuka
- Sticky navbar.
- Hero section dengan foto gedung kampus.
- Card dengan sudut sedikit membulat.
- Button.
- Search bar.
- Filter.
- Status badge.
- Data table.
- Form.
- Sidebar administrator.
- Footer.

### Konsep Desain
Menggunakan konsep Corporate Academic Design yang formal, profesional, modern, dan minimalis. Warna merah digunakan sebagai identitas utama institusi, sedangkan warna navy memberikan kesan tegas dan profesional.

Tampilan mengutamakan hierarki visual yang jelas, penggunaan ruang kosong yang seimbang, tipografi yang konsisten, dan navigasi yang mudah dipahami.

Menggunakan foto kampus, laboratorium, kegiatan mahasiswa, serta lingkungan industri yang realistis. Menghindari penggunaan gradient, animasi berlebihan, dan dekorasi yang tidak diperlukan.

### Responsive Design
- Desktop: 1366 px.
- Mobile: 360 px.
- Navigasi mobile menggunakan hamburger menu.
- Layout menyesuaikan ukuran layar.
- Tidak terdapat horizontal overflow.

## 11. Teknologi yang Digunakan
- Laravel 13
- Blade Template Engine
- Tailwind CSS
- Alpine.js
- MySQL
- PostgreSQL
- Supabase
- Vercel
- Google Stitch
- Antigravity IDE
- OpenCode
- Git dan GitHub

## 12. Kriteria Selesai
- Seluruh halaman publik dapat diakses tanpa login.
- Seluruh fitur dasar portal tersedia.
- Modul mitra industri berfungsi dengan baik.
- Modul lowongan magang berfungsi dengan baik.
- Pencarian dan filter dapat digunakan.
- Administrator dapat melakukan login dan logout.
- Seluruh fitur CRUD dapat dijalankan.
- Tampilan responsif pada desktop dan mobile.
- Database lokal dan online berfungsi.
- Website berhasil di-deploy ke Vercel.
- Dokumentasi proyek dan prompt tersedia.