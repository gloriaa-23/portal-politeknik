<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $announcements = [
            [
                'title' => 'Pembukaan Pendaftaran Magang Industri Semester Genap Tahun Akademik 2026/2027',
                'number' => '142/PCT-PKI/V/2026',
                'category' => 'Magang & Karier',
                'excerpt' => 'Batas akhir unggah berkas lamaran dan portofolio mahasiswa tingkat akhir pada 15 Juni 2026.',
                'content' => "Sehubungan dengan pelaksanaan program magang industri wajib bagi mahasiswa Diploma III (semester 6) dan Sarjana Terapan (semester 7 & 8), Pusat Karier & Kemitraan Industri Politeknik Cipta Teknologi resmi membuka pendaftaran penempatan magang pada 48 perusahaan mitra.\n\nMahasiswa yang memenuhi syarat akademik dipersilakan meninjau daftar posisi yang tersedia pada halaman Lowongan Magang serta melengkapi dokumen administrasi sebelum batas waktu yang ditentukan.\n\n## Jadwal Penting Pelaksanaan\n- Pendaftaran & Unggah Berkas: 25 Mei – 15 Juni 2026\n- Seleksi & Wawancara Perusahaan Mitra: 18 – 30 Juni 2026\n- Pengumuman Penempatan Final: 06 Juli 2026\n\n## Ketentuan & Persyaratan\n- Mahasiswa aktif dengan IPK minimal 2,75 dan telah menyelesaikan seluruh mata kuliah praktikum dasar.\n- Melampirkan CV terbaru, transkrip nilai sementara, dan tautan portofolio proyek laboratorium.\n- Mengunggah berkas melalui portal Lowongan Magang sebelum batas akhir pendaftaran.",
                'publisher' => 'Pusat Karier & Kemitraan Industri',
                'published_at' => '2026-05-22',
                'status' => 'Berlaku',
            ],
            [
                'title' => 'Jadwal Pelaksanaan Uji Sertifikasi Kompetensi BNSP Gelombang II Tahun 2026',
                'number' => '138/PCT-BAAK/V/2026',
                'category' => 'Akademik',
                'excerpt' => 'Wajib diikuti oleh seluruh mahasiswa semester 6 (D3) dan semester 8 (D4) sebelum sidang tugas akhir.',
                'content' => "Uji Sertifikasi Kompetensi BNSP Gelombang II tahun 2026 akan dilaksanakan pada 8–12 Juni 2026 di Laboratorium Terpadu Politeknik Cipta Teknologi.\n\nUji kompetensi ini wajib diikuti seluruh mahasiswa semester 6 (D3) dan semester 8 (D4) sebelum menempuh sidang tugas akhir.\n\n## Skema Uji Kompetensi\n- D3 Teknik Informatika: Pemrograman Web dan Basis Data\n- D3 Teknik Mesin: Pemesinan CNC\n- D3 Teknik Elektro: Otomasi Industri\n- D3 Akuntansi: Teknisi Akuntansi\n- D4 TRPL: Rekayasa Perangkat Lunak\n\nPeserta wajib melakukan registrasi ulang melalui program studi masing-masing paling lambat 3 Juni 2026.",
                'publisher' => 'Bagian Administrasi Akademik',
                'published_at' => '2026-05-19',
                'status' => 'Berlaku',
            ],
            [
                'title' => 'Penetapan Penerima Beasiswa Prestasi Vokasi & Kemitraan Industri Tahun 2026',
                'number' => '131/PCT-KMH/V/2026',
                'category' => 'Beasiswa',
                'excerpt' => 'Daftar mahasiswa penerima beasiswa potongan biaya pendidikan dan tunjangan riset terapan.',
                'content' => "Berdasarkan hasil seleksi berkas dan wawancara, berikut ditetapkan mahasiswa penerima Beasiswa Prestasi Vokasi & Kemitraan Industri Tahun 2026.\n\nPenerima beasiswa berhak atas potongan biaya pendidikan sebesar 50% dan tunjangan riset terapan selama dua semester.\n\n## Ketentuan Penerima\n- Mempertahankan indeks prestasi kumulatif minimal 3,25 setiap semester.\n- Terlibat aktif dalam proyek riset terapan bersama mitra industri.\n- Menyampaikan laporan perkembangan studi setiap akhir semester kepada Bagian Kemahasiswaan.",
                'publisher' => 'Bagian Kemahasiswaan',
                'published_at' => '2026-05-15',
                'status' => 'Berlaku',
            ],
            [
                'title' => 'Kalender Akademik & Jadwal Pengisian Kartu Rencana Studi (KRS) Semester Gasal',
                'number' => '127/PCT-BAAK/V/2026',
                'category' => 'Akademik',
                'excerpt' => 'Pengisian KRS daring dibuka mulai 3 hingga 14 Agustus 2026 melalui sistem informasi akademik.',
                'content' => "Pengisian Kartu Rencana Studi (KRS) Semester Gasal Tahun Akademik 2026/2027 dilaksanakan secara daring mulai 3 hingga 14 Agustus 2026.\n\nMahasiswa wajib melakukan konsultasi akademik dengan dosen wali sebelum mengunci KRS melalui sistem informasi akademik.\n\n## Tanggal Penting\n- Pembukaan KRS daring: 3 Agustus 2026\n- Batas akhir konsultasi dosen wali: 12 Agustus 2026\n- Penutupan KRS: 14 Agustus 2026\n- Awal perkuliahan: 31 Agustus 2026",
                'publisher' => 'Bagian Administrasi Akademik',
                'published_at' => '2026-05-10',
                'status' => 'Berlaku',
            ],
            [
                'title' => 'Rekrutmen Delegasi Kompetisi Inovasi Teknologi Vokasi Tingkat Nasional',
                'number' => '119/PCT-KMH/V/2026',
                'category' => 'Kemahasiswaan',
                'excerpt' => 'Seleksi proposal tim lintas program studi untuk kategori IoT, otomasi manufaktur, dan aplikasi web.',
                'content' => "Politeknik Cipta Teknologi membuka rekrutmen delegasi untuk Kompetisi Inovasi Teknologi Vokasi Tingkat Nasional 2026.\n\nSeleksi terbuka bagi tim lintas program studi dengan kategori inovasi IoT, otomasi manufaktur, dan aplikasi web.\n\n## Persyaratan\n- Tim terdiri dari maksimal tiga mahasiswa aktif dari program studi berbeda.\n- Mengajukan proposal inovasi yang menjawab permasalahan industri nyata.\n- Memiliki dosen pembimbing dari program studi asal.\n\nBatas akhir pengumpulan proposal adalah 29 Mei 2026 melalui Bagian Kemahasiswaan.",
                'publisher' => 'Bagian Kemahasiswaan',
                'published_at' => '2026-05-04',
                'status' => 'Berlaku',
            ],
            [
                'title' => 'Pelaksanaan Yudisium dan Wisuda Periode XVII Tahun 2026',
                'number' => '112/PCT-BAAK/V/2026',
                'category' => 'Akademik',
                'excerpt' => 'Yudisium calon wisudawan periode XVII dilaksanakan pada 20 Juni 2026 di Auditorium Utama kampus.',
                'content' => "Yudisium calon wisudawan Periode XVII tahun 2026 dilaksanakan pada 20 Juni 2026 di Auditorium Utama kampus.\n\nCalon wisudawan wajib menyelesaikan seluruh administrasi akademik dan keuangan paling lambat 12 Juni 2026.\n\n## Berkas yang Diserahkan\n- Bebas pustaka dan bebas laboratorium.\n- Salinan tugas akhir yang telah disahkan dosen pembimbing.\n- Bukti unggah karya ilmiah ke repositori kampus.",
                'publisher' => 'Bagian Administrasi Akademik',
                'published_at' => '2026-04-28',
                'status' => 'Tidak Berlaku',
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::query()->updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
