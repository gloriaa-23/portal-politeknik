<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $news = [
            [
                'title' => 'Politeknik Cipta Teknologi Jalin Kerja Sama Strategis dengan 12 Perusahaan Teknologi & Manufaktur Nasional',
                'category' => 'Kemitraan Industri',
                'excerpt' => 'Kesepakatan ini mencakup penyelarasan kurikulum berbasis kompetensi industri, perluasan kuota magang mahasiswa selama dua semester, serta pendampingan proyek akhir oleh praktisi senior.',
                'content' => "JAKARTA SELATAN — Politeknik Cipta Teknologi resmi menandatangani nota kesepahaman (MoU) kemitraan strategis bersama 12 perusahaan terkemuka di bidang rekayasa perangkat lunak, komputasi awan, otomasi industri, dan manufaktur presisi. Acara penandatanganan berlangsung di Auditorium Utama kampus dan dihadiri jajaran pimpinan institusi, ketua program studi, serta perwakilan direksi perusahaan mitra.\n\nMelalui kerja sama ini, jumlah total mitra industri aktif Politeknik Cipta Teknologi kini mencapai 48 perusahaan. Kolaborasi tersebut dirancang untuk memastikan mahasiswa tidak hanya memahami landasan teori di ruang kuliah, tetapi juga terlibat langsung dalam alur kerja industri modern sebelum menyelesaikan masa studi.\n\n## Perluasan Kuota Magang dan Riset Terapan\nSalah satu poin utama dalam kesepakatan ini adalah pembukaan 185 kuota magang terstruktur untuk semester ganjil dan genap tahun akademik 2026/2027. Mahasiswa program Diploma III (D3) akan menjalani program magang selama satu semester penuh, sementara mahasiswa Sarjana Terapan (D4) Teknologi Rekayasa Perangkat Lunak mendapatkan penempatan industri selama dua semester.\n\n> \"Kemitraan industri adalah jantung pendidikan vokasi. Dengan keterlibatan 12 mitra baru ini, kurikulum, standar proyek laboratorium, hingga evaluasi kompetensi lulusan kami selaraskan langsung dengan kebutuhan nyata di lapangan.\" — Dr. Ir. Hendrawan Wijaya, M.T., Direktur Politeknik Cipta Teknologi\n\n## Poin Kesepakatan Kemitraan\n- Penyelarasan silabus praktikum dan sertifikasi kompetensi teknis bersama praktisi industri sebagai dosen tamu.\n- Pembukaan jalur rekrutmen prioritas bagi lulusan berpredikat kompeten pada uji sertifikasi BNSP.\n- Pendampingan proyek tugas akhir mahasiswa berbasis studi kasus efisiensi sistem produksi dan digitalisasi bisnis.\n\nPendaftaran seleksi magang untuk gelombang pertama bersama 12 mitra baru tersebut akan dibuka mulai awal Juni 2026 melalui Portal Lowongan Magang resmi Politeknik Cipta Teknologi. Mahasiswa diimbau untuk mempersiapkan portofolio proyek laboratorium dan transkrip nilai terbaru.",
                'image' => 'seed/news-mou.png',
                'author' => 'Humas & Kerja Sama',
                'published_at' => '2026-05-18',
                'status' => 'Terbit',
            ],
            [
                'title' => 'Tim Robotika PCT Raih Medali Emas Kontes Otomasi Industri Nasional 2026',
                'category' => 'Prestasi Mahasiswa',
                'excerpt' => 'Kolaborasi mahasiswa D3 Teknik Elektro dan D3 Teknik Mesin berhasil mengungguli 34 tim perguruan tinggi vokasi lewat sistem kendali lengan robot presisi.',
                'content' => "Tim Robotika Politeknik Cipta Teknologi berhasil meraih medali emas pada Kontes Otomasi Industri Nasional 2026 yang diikuti 34 tim dari perguruan tinggi vokasi seluruh Indonesia.\n\nKemenangan ini berkat sistem kendali lengan robot presisi hasil kolaborasi mahasiswa D3 Teknik Elektro dan D3 Teknik Mesin yang dikembangkan di Laboratorium Otomasi Industri kampus.\n\n## Apresiasi Pimpinan Kampus\nDirektur Politeknik Cipta Teknologi menyampaikan apresiasi atas kerja keras tim dan menegaskan bahwa capaian ini merupakan bukti kualitas pembelajaran berbasis proyek di program studi vokasi.",
                'image' => 'seed/news-robot.png',
                'author' => 'Kemahasiswaan',
                'published_at' => '2026-05-14',
                'status' => 'Terbit',
            ],
            [
                'title' => 'Kuliah Umum Arsitektur Cloud & Keamanan Siber Bersama Praktisi Perbankan Digital',
                'category' => 'Kegiatan Kampus',
                'excerpt' => 'Lebih dari 320 mahasiswa jurusan informatika mengikuti sesi bedah kasus infrastruktur cloud berkeandalan tinggi dan audit keamanan aplikasi web.',
                'content' => "Lebih dari 320 mahasiswa jurusan informatika mengikuti kuliah umum bertema arsitektur cloud dan keamanan siber yang menghadirkan praktisi dari perbankan digital nasional.\n\nDalam sesi ini, mahasiswa membedah kasus nyata infrastruktur cloud berkeandalan tinggi serta metodologi audit keamanan aplikasi web yang diterapkan di industri perbankan.\n\nKegiatan ini merupakan bagian dari program dosen praktisi yang rutin diselenggarakan bersama perusahaan mitra Politeknik Cipta Teknologi.",
                'image' => 'seed/news-seminar.png',
                'author' => 'Jurusan TI',
                'published_at' => '2026-05-09',
                'status' => 'Terbit',
            ],
            [
                'title' => '94% Lulusan Wisuda Periode XVI Terserap di Perusahaan Mitra Sebelum Kelulusan',
                'category' => 'Akademik',
                'excerpt' => 'Tingginya angka keterserapan lulusan didorong oleh program magang terstruktur dan uji kompetensi sertifikasi BNSP yang wajib ditempuh mahasiswa tingkat akhir.',
                'content' => "Sebanyak 94% lulusan Wisuda Periode XVI Politeknik Cipta Teknologi telah terserap bekerja di perusahaan mitra industri sebelum masa kelulusan.\n\nCapaian ini didorong oleh program magang terstruktur, sertifikasi kompetensi BNSP, serta jalur rekrutmen prioritas yang dibuka bersama perusahaan mitra.\n\nPusat Karier akan terus memperluas kemitraan untuk mempertahankan tingkat keterserapan lulusan di atas 90% setiap tahun.",
                'image' => 'seed/news-graduation.png',
                'author' => 'Pusat Karier',
                'published_at' => '2026-05-02',
                'status' => 'Terbit',
            ],
            [
                'title' => 'Peresmian Laboratorium Cloud Computing & Pengujian Perangkat Lunak Terpadu',
                'category' => 'Akademik',
                'excerpt' => 'Fasilitas baru dengan 40 workstation dual-monitor dan server lokal ini disiapkan untuk menunjang pembelajaran berbasis proyek mahasiswa D4 TRPL.',
                'content' => "Politeknik Cipta Teknologi meresmikan Laboratorium Cloud Computing & Pengujian Perangkat Lunak Terpadu yang berlokasi di Gedung B.\n\nFasilitas ini dilengkapi 40 workstation dual-monitor, klaster server lokal untuk simulasi kontainer, serta perangkat pengujian keamanan aplikasi untuk menunjang pembelajaran berbasis proyek mahasiswa D4 Teknologi Rekayasa Perangkat Lunak.\n\nLaboratorium akan digunakan bersama oleh program D3 Teknik Informatika dan D4 TRPL untuk praktikum, proyek akhir, serta pelatihan sertifikasi kompetensi.",
                'image' => 'seed/trpl-lab.jpg',
                'author' => 'Sarana Prasarana',
                'published_at' => '2026-04-26',
                'status' => 'Terbit',
            ],
            [
                'title' => 'Hibah Mesin CNC 5-Axis dari Mitra Manufaktur Otomotif untuk Bengkel Teknik Mesin',
                'category' => 'Kemitraan Industri',
                'excerpt' => 'Dukungan peralatan industri ini memperkuat kompetensi mahasiswa dalam pemrograman CAD/CAM serta produksi komponen presisi standar pabrik.',
                'content' => "PT Baja Karya Mandiri menyerahkan hibah satu unit mesin CNC 5-axis kepada Bengkel Teknik Mesin Politeknik Cipta Teknologi sebagai bagian dari penguatan kemitraan pendidikan vokasi.\n\nPeralatan ini akan digunakan mahasiswa D3 Teknik Mesin untuk praktikum pemrograman CAD/CAM dan produksi komponen presisi sesuai standar pabrik.\n\n## Dukungan Kurikulum Industri\nPeralatan hibah juga menunjang penyelarasan modul praktik bersama praktisi industri serta penyiapan mahasiswa menghadapi uji kompetensi pemesinan CNC.",
                'image' => 'seed/workshop-cnc.jpg',
                'author' => 'Teknik Mesin',
                'published_at' => '2026-04-19',
                'status' => 'Terbit',
            ],
            [
                'title' => 'Politeknik Cipta Teknologi Gelar Job Fair Vokasi & Seleksi Magang Gelombang II',
                'category' => 'Kegiatan Kampus',
                'excerpt' => 'Sebanyak 28 perusahaan mitra membuka sesi wawancara langsung di kampus untuk menjaring kandidat magang dan tenaga kerja terampil.',
                'content' => "Politeknik Cipta Teknologi menyelenggarakan Job Fair Vokasi & Seleksi Magang Gelombang II di Auditorium Utama kampus.\n\nSebanyak 28 perusahaan mitra industri membuka booth dan sesi wawancara langsung untuk menjaring kandidat magang serta tenaga kerja terampil dari mahasiswa dan alumni.\n\nPeserta juga memperoleh layanan konsultasi CV, simulasi wawancara kerja, dan informasi jalur rekrutmen prioritas dari mitra industri.",
                'image' => 'seed/news-campus.png',
                'author' => 'Humas Kampus',
                'published_at' => '2026-04-11',
                'status' => 'Terbit',
            ],
            [
                'title' => 'Workshop Penyusunan Kurikulum Berbasis Proyek Bersama Dosen Praktisi Industri',
                'category' => 'Kemitraan Industri',
                'excerpt' => 'Draf kurikulum semester ganjil 2026/2027 disusun bersama praktisi untuk memastikan capaian pembelajaran selaras kebutuhan industri.',
                'content' => "Program studi di lingkungan Politeknik Cipta Teknologi menggelar workshop penyusunan kurikulum berbasis proyek bersama dosen praktisi dari perusahaan mitra.\n\nWorkshop menghasilkan draf capaian pembelajaran dan skema proyek laboratorium untuk semester ganjil 2026/2027.\n\nDraf tersebut akan ditelaah bersama tim penjaminan mutu sebelum ditetapkan sebagai kurikulum operasional program studi.",
                'image' => 'seed/news-seminar.png',
                'author' => 'Humas & Kerja Sama',
                'published_at' => '2026-03-28',
                'status' => 'Draft',
            ],
        ];

        foreach ($news as $item) {
            News::query()->updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
