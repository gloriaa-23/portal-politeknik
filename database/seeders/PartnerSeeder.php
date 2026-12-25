<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        $partners = [
            [
                'name' => 'PT Nusantara Cloud Indonesia',
                'industry' => 'Teknologi Informasi',
                'location' => 'Jakarta Selatan',
                'description' => 'Mitra strategis pengembangan kompetensi komputasi awan, arsitektur backend, dan penyaluran magang mahasiswa D3 Teknik Informatika serta D4 TRPL.',
                'website' => 'https://nusantaracloud.co.id',
                'partnership_year' => 2021,
            ],
            [
                'name' => 'PT Manufaktur Presisi',
                'industry' => 'Manufaktur & Otomasi',
                'location' => 'Cikarang, Bekasi',
                'description' => 'Kolaborasi penyusunan modul pemesinan CNC presisi, sistem kendali PLC, dan penempatan magang industri bagi mahasiswa Teknik Mesin dan Elektro.',
                'website' => 'https://manufakturpresisi.co.id',
                'partnership_year' => 2020,
            ],
            [
                'name' => 'PT Daya Energi Prima',
                'industry' => 'Energi & Kelistrikan',
                'location' => 'Bandung, Jawa Barat',
                'description' => 'Kemitraan penelitian terapan efisiensi energi gedung, instalasi panel distribusi daya, serta program magang teknik tenaga listrik terbarukan.',
                'website' => 'https://dayaenergiprima.co.id',
                'partnership_year' => 2022,
            ],
            [
                'name' => 'KAP Finansia Mandiri',
                'industry' => 'Akuntansi & Audit',
                'location' => 'Surabaya, Jawa Timur',
                'description' => 'Menyelenggarakan program magang audit laporan keuangan, kepatuhan perpajakan korporat, dan pelatihan perangkat lunak akuntansi bagi mahasiswa D3 Akuntansi.',
                'website' => 'https://finansiamandiri.co.id',
                'partnership_year' => 2021,
            ],
            [
                'name' => 'PT Sinar Telekomunikasi',
                'industry' => 'Telekomunikasi',
                'location' => 'Jakarta Pusat',
                'description' => 'Mendukung sertifikasi jaringan serat optik, pengelolaan pusat operasi jaringan (NOC), serta penyerapan lulusan D3 Teknik Elektro dan Informatika.',
                'website' => 'https://sinartelekomunikasi.co.id',
                'partnership_year' => 2019,
            ],
            [
                'name' => 'PT Inovasi Sistem Cerdas',
                'industry' => 'Teknologi Informasi',
                'location' => 'BSD City, Tangerang',
                'description' => 'Menghadirkan dosen praktisi keamanan siber, pengujian perangkat lunak otomatis, dan proyek akhir industri bagi mahasiswa Sarjana Terapan TRPL.',
                'website' => 'https://inovasisistemcerdas.co.id',
                'partnership_year' => 2023,
            ],
            [
                'name' => 'PT Karya Logistik Terpadu',
                'industry' => 'Logistik & Rantai Pasok',
                'location' => 'Jakarta Utara',
                'description' => 'Kemitraan digitalisasi sistem manajemen pergudangan, pelacakan armada berbasis IoT, serta magang akuntansi operasional rantai pasok.',
                'website' => 'https://karyalogistikterpadu.co.id',
                'partnership_year' => 2022,
            ],
            [
                'name' => 'PT Baja Karya Mandiri',
                'industry' => 'Manufaktur & Otomasi',
                'location' => 'Karawang, Jawa Barat',
                'description' => 'Menyediakan fasilitas praktik kerja lapangan pada lini produksi baja otomotif, inspeksi mutu material, dan pemeliharaan mesin berat.',
                'website' => 'https://bajakaryamandiri.co.id',
                'partnership_year' => 2020,
            ],
            [
                'name' => 'PT Sentosa Finansial Digital',
                'industry' => 'Akuntansi & Audit',
                'location' => 'Semarang, Jawa Tengah',
                'description' => 'Program magang terstruktur pada sistem ERP keuangan, pelaporan pajak elektronik, serta analisis data transaksi bagi mahasiswa Akuntansi dan TI.',
                'website' => 'https://sentosafinansialdigital.co.id',
                'partnership_year' => 2024,
            ],
        ];

        foreach ($partners as $partner) {
            Partner::query()->updateOrCreate(
                ['name' => $partner['name']],
                $partner
            );
        }
    }
}
