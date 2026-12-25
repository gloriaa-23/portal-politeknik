<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Laboratorium Komputer & Rekayasa Perangkat Lunak',
                'category' => 'Laboratorium Komputer',
                'building_location' => 'Gedung B, Lantai 2–3',
                'capacity' => '40 Mahasiswa / Ruang',
                'description' => 'Dilengkapi 160 unit workstation dual-monitor berprosesor generasi terbaru, klaster server lokal untuk simulasi komputasi awan, serta perangkat jaringan enterprise untuk praktikum keamanan siber dan basis data.',
                'image' => 'seed/lab-rpl.png',
                'sort_order' => 1,
            ],
            [
                'name' => 'Bengkel Teknik Mesin & Manufaktur CNC',
                'category' => 'Bengkel Teknik',
                'building_location' => 'Gedung Bengkel C, Lantai 1',
                'capacity' => '3 Area Workshop',
                'description' => 'Workshop produksi industri yang dilengkapi mesin bubut dan frais CNC 3-axis hingga 5-axis, alat uji metrologi presisi, area pengelasan standar K3, serta stasiun pemrograman CAD/CAM.',
                'image' => 'seed/workshop-cnc.jpg',
                'sort_order' => 2,
            ],
            [
                'name' => 'Bengkel Otomasi Industri & Teknik Elektro',
                'category' => 'Bengkel Teknik',
                'building_location' => 'Gedung Bengkel C, Lantai 2',
                'capacity' => '24 Meja Kerja PLC & Instrumentasi',
                'description' => 'Fasilitas praktik kendali industri berbasis PLC, sistem pneumatik-hidrolik, panel instalasi tenaga listrik, dan perangkat uji Internet of Things untuk simulasi lini produksi otomatis.',
                'image' => 'seed/fasilitas-otomasi.png',
                'sort_order' => 3,
            ],
            [
                'name' => 'Perpustakaan Pusat & Ruang Baca Digital',
                'category' => 'Perpustakaan',
                'building_location' => 'Gedung Utama A, Lantai 2',
                'capacity' => '18.500+ Koleksi & E-Journal',
                'description' => 'Menyediakan lebih dari 18.500 koleksi buku referensi teknik, jurnal ilmiah terapan nasional dan internasional, akses repositori tugas akhir, serta bilik diskusi tenang dengan konektivitas nirkabel berkecepatan tinggi.',
                'image' => 'seed/fasilitas-perpustakaan.png',
                'sort_order' => 4,
            ],
            [
                'name' => 'Ruang Kuliah Terpadu & Ruang Seminar',
                'category' => 'Ruang Kuliah',
                'building_location' => 'Gedung A & B, Lantai 1–4',
                'capacity' => '28 Ruang Kelas & 1 Auditorium',
                'description' => 'Ruang kelas berpendingin udara dengan tata akustik terukur, proyektor resolusi tinggi, sistem audio konferensi untuk kuliah tamu daring, serta tata kursi ergonomis untuk diskusi studi kasus kelompok.',
                'image' => 'seed/fasilitas-kelas.png',
                'sort_order' => 5,
            ],
            [
                'name' => 'Student Center & Ruang Kolaborasi Mahasiswa',
                'category' => 'Area Aktivitas Mahasiswa',
                'building_location' => 'Gedung Student Center, Lantai 1',
                'capacity' => 'Kapasitas 150 Mahasiswa',
                'description' => 'Pusat kegiatan unit kemahasiswaan, ruang kerja bersama untuk persiapan proyek tim dan kompetisi inovasi, sekretariat organisasi mahasiswa, serta kantin sehat dan area terbuka hijau kampus.',
                'image' => 'seed/fasilitas-student-center.png',
                'sort_order' => 6,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->updateOrCreate(
                ['name' => $facility['name']],
                $facility
            );
        }
    }
}
