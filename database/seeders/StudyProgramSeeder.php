<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'name' => 'D3 Teknik Informatika',
                'degree_level' => 'D3',
                'accreditation' => 'Unggul',
                'duration_semesters' => 6,
                'credits' => 108,
                'degree_title' => 'A.Md.Kom.',
                'internship_scheme' => '1 Semester Industri',
                'short_description' => 'Mempersiapkan ahli madya di bidang pengembangan aplikasi web dan mobile, administrasi basis data, serta pengelolaan jaringan komputer perusahaan.',
                'description' => "Program Studi D3 Teknik Informatika mempersiapkan tenaga ahli madya yang kompeten dalam merancang, membangun, dan memelihara sistem informasi serta infrastruktur jaringan komputer organisasi. Pembelajaran menekankan praktik laboratorium dan proyek nyata bersama mitra industri.\n\nPada semester akhir, mahasiswa menjalani magang industri selama satu semester penuh untuk mengaplikasikan keahlian pengembangan aplikasi, basis data, dan jaringan di lingkungan kerja profesional.",
                'competencies' => [
                    'Mengembangkan aplikasi web dan mobile menggunakan kerangka kerja modern.',
                    'Merancang dan mengelola basis data relasional serta layanan backend.',
                    'Mengonfigurasi, memelihara, dan mengamankan jaringan komputer perusahaan.',
                    'Melakukan pengujian perangkat lunak serta menyusun dokumentasi teknis sistem.',
                ],
                'career_prospects' => [
                    ['title' => 'Web Developer', 'description' => 'Pengembang aplikasi web frontend dan backend pada perusahaan teknologi dan instansi.'],
                    ['title' => 'Database Administrator', 'description' => 'Pengelola basis data, optimasi query, dan menjaga integritas data organisasi.'],
                    ['title' => 'Network Administrator', 'description' => 'Pengelola infrastruktur jaringan, server, dan keamanan sistem informasi.'],
                    ['title' => 'IT Support Specialist', 'description' => 'Penanganan operasional teknologi informasi dan dukungan pengguna.'],
                ],
                'supporting_facilities' => [
                    'Lab Pemrograman Web & Mobile: 40 workstation dengan lingkungan pengembangan terbaru.',
                    'Lab Jaringan Komputer: perangkat router, switch, dan simulasi topologi jaringan.',
                    'Lab Basis Data: server basis data untuk praktikum administrasi dan optimasi query.',
                ],
                'certification' => 'Lulusan dibekali sertifikat uji kompetensi BNSP skema Pemrograman Web, Basis Data, dan Teknisi Jaringan.',
                'image' => 'seed/prodi-ti.png',
                'sort_order' => 1,
            ],
            [
                'name' => 'D3 Teknik Mesin',
                'degree_level' => 'D3',
                'accreditation' => 'Baik Sekali',
                'duration_semesters' => 6,
                'credits' => 108,
                'degree_title' => 'A.Md.T.',
                'internship_scheme' => '1 Semester Industri',
                'short_description' => 'Fokus pada perancangan komponen manufaktur CAD/CAM, pengoperasian mesin CNC presisi, serta pemeliharaan sistem mekanik industri.',
                'description' => "Program Studi D3 Teknik Mesin membekali mahasiswa dengan kompetensi perancangan manufaktur berbasis CAD/CAM, pemesinan CNC presisi, serta pemeliharaan sistem mekanik industri. Praktik di bengkel berstandar industri menjadi porsi utama pembelajaran.\n\nMahasiswa menjalani magang industri selama satu semester untuk bekerja langsung pada lini produksi, inspeksi mutu, dan pemeliharaan mesin bersama perusahaan manufaktur mitra.",
                'competencies' => [
                    'Membaca dan merancang gambar teknik manufaktur menggunakan CAD/CAM.',
                    'Mengoperasikan mesin bubut dan frais CNC 3-axis hingga 5-axis.',
                    'Melakukan pengukuran metrologi presisi dan pengendalian mutu komponen.',
                    'Melaksanakan pemeliharaan preventif sistem mekanik dan pengelasan standar K3.',
                ],
                'career_prospects' => [
                    ['title' => 'CNC Operator / Programmer', 'description' => 'Pengoperasi dan pemrogram mesin CNC pada industri manufaktur presisi.'],
                    ['title' => 'Mechanical Maintenance Technician', 'description' => 'Pemeliharaan dan perbaikan sistem mekanik mesin produksi industri.'],
                    ['title' => 'CAD/CAM Drafter', 'description' => 'Perancang gambar kerja dan simulasi jalur pemesinan komponen.'],
                    ['title' => 'Quality Control Inspector', 'description' => 'Pemeriksa mutu dimensi dan toleransi komponen sesuai standar pabrik.'],
                ],
                'supporting_facilities' => [
                    'Bengkel Pemesinan CNC: mesin bubut dan frais CNC 3-axis hingga 5-axis.',
                    'Lab CAD/CAM: workstation perancangan dan simulasi jalur pemesinan.',
                    'Area Pengelasan: stasiun las standar keselamatan kerja (K3).',
                ],
                'certification' => 'Lulusan dibekali sertifikat uji kompetensi BNSP skema Pemesinan CNC dan Gambar Teknik Manufaktur.',
                'image' => 'seed/prodi-mesin.png',
                'sort_order' => 2,
            ],
            [
                'name' => 'D3 Teknik Elektro',
                'degree_level' => 'D3',
                'accreditation' => 'Unggul',
                'duration_semesters' => 6,
                'credits' => 108,
                'degree_title' => 'A.Md.T.',
                'internship_scheme' => '1 Semester Industri',
                'short_description' => 'Mendalami otomasi industri berbasis PLC, instrumentasi kendali, instalasi sistem tenaga listrik, serta integrasi perangkat Internet of Things.',
                'description' => "Program Studi D3 Teknik Elektro mendidik mahasiswa untuk merancang, memasang, dan memelihara sistem otomasi industri berbasis PLC, instrumentasi kendali, instalasi tenaga listrik, serta perangkat IoT terapan.\n\nPraktik laboratorium dan magang industri satu semester membekali mahasiswa dengan pengalaman langsung menangani panel kendali, sistem proteksi, dan lini produksi otomatis.",
                'competencies' => [
                    'Memprogram dan menguji sistem kendali PLC serta antarmuka HMI.',
                    'Merancang dan memasang panel distribusi tenaga listrik sesuai standar PUIL.',
                    'Mengkalibrasi instrumen sensor dan aktuator industri.',
                    'Mengintegrasikan perangkat Internet of Things untuk pemantauan lini produksi.',
                ],
                'career_prospects' => [
                    ['title' => 'Industrial Automation Engineer', 'description' => 'Perancang dan pemelihara sistem otomasi lini produksi industri.'],
                    ['title' => 'Electrical Panel Technician', 'description' => 'Perakit dan penguji panel distribusi serta kendali tenaga listrik.'],
                    ['title' => 'Instrumentation & Control Technician', 'description' => 'Teknisi kalibrasi dan pemeliharaan instrumen kendali proses.'],
                    ['title' => 'IoT System Integrator', 'description' => 'Pengembang solusi pemantauan dan kendali berbasis perangkat IoT.'],
                ],
                'supporting_facilities' => [
                    'Lab Kendali PLC & Instrumentasi: 24 meja kerja PLC dan modul pneumatik-hidrolik.',
                    'Lab Instalasi Tenaga Listrik: panel distribusi dan perangkat uji proteksi.',
                    'Lab IoT Terapan: perangkat sensor, mikrokontroler, dan gateway industri.',
                ],
                'certification' => 'Lulusan dibekali sertifikat uji kompetensi BNSP skema Otomasi Industri dan Instalasi Tenaga Listrik.',
                'image' => 'seed/prodi-elektro.png',
                'sort_order' => 3,
            ],
            [
                'name' => 'D3 Akuntansi',
                'degree_level' => 'D3',
                'accreditation' => 'Unggul',
                'duration_semesters' => 6,
                'credits' => 108,
                'degree_title' => 'A.Md.Ak.',
                'internship_scheme' => '1 Semester Industri',
                'short_description' => 'Membekali mahasiswa dengan keahlian penyusunan laporan keuangan korporat, perpajakan digital, audit internal, dan sistem akuntansi berbasis ERP.',
                'description' => "Program Studi D3 Akuntansi menyiapkan tenaga ahli madya di bidang akuntansi keuangan, perpajakan korporat, audit internal, dan sistem informasi akuntansi digital yang siap bekerja di perusahaan maupun kantor akuntan publik.\n\nMahasiswa menjalani magang industri selama satu semester di kantor akuntan publik, perusahaan mitra, atau lembaga keuangan untuk menerapkan siklus akuntansi dan kepatuhan perpajakan secara nyata.",
                'competencies' => [
                    'Menyusun laporan keuangan korporat sesuai standar akuntansi yang berlaku.',
                    'Menghitung, melaporkan, dan mengelola kepatuhan perpajakan perusahaan.',
                    'Melaksanakan audit internal dan pengendalian internal atas siklus transaksi.',
                    'Mengoperasikan perangkat lunak akuntansi dan sistem ERP keuangan.',
                ],
                'career_prospects' => [
                    ['title' => 'Junior Accountant', 'description' => 'Penyusun laporan keuangan dan pengelola jurnal transaksi perusahaan.'],
                    ['title' => 'Tax Staff', 'description' => 'Pengelola kepatuhan dan pelaporan perpajakan korporat.'],
                    ['title' => 'Internal Auditor Assistant', 'description' => 'Pendukung pelaksanaan audit internal dan pengendalian mutu.'],
                    ['title' => 'ERP Accounting Analyst', 'description' => 'Pengguna dan penganalisis data keuangan pada sistem ERP.'],
                ],
                'supporting_facilities' => [
                    'Lab Akuntansi Komputer: 40 workstation dengan perangkat lunak akuntansi dan ERP.',
                    'Lab Perpajakan Digital: simulasi pelaporan SPT elektronik dan faktur pajak.',
                    'Ruang Praktik Audit: studi kasus audit laporan keuangan bersama praktisi.',
                ],
                'certification' => 'Lulusan dibekali sertifikat uji kompetensi BNSP skema Teknisi Akuntansi dan Komputer Akuntansi.',
                'image' => 'seed/prodi-akuntansi.jpg',
                'sort_order' => 4,
            ],
            [
                'name' => 'D4 Teknologi Rekayasa Perangkat Lunak',
                'degree_level' => 'D4',
                'accreditation' => 'Unggul',
                'duration_semesters' => 8,
                'credits' => 144,
                'degree_title' => 'S.Tr.Kom.',
                'internship_scheme' => '2 Semester Industri',
                'short_description' => 'Program Sarjana Terapan yang mencetak arsitek perangkat lunak, rekayasa cloud, dan keamanan siber dengan skema magang industri selama 2 semester.',
                'description' => "Program Studi D4 Teknologi Rekayasa Perangkat Lunak (TRPL) menggabungkan landasan rekayasa perangkat lunak modern dengan praktik pengembangan sistem nyata melalui metode Project-Based Learning. Setiap semester, mahasiswa menyelesaikan proyek perangkat lunak terintegrasi yang dikaji bersama dosen praktisi dari perusahaan mitra teknologi.\n\nPada tahun keempat, mahasiswa menjalani program magang industri terstruktur selama dua semester penuh untuk mengaplikasikan keahlian backend, frontend, DevOps, maupun keamanan aplikasi di lingkungan kerja profesional.",
                'competencies' => [
                    'Merancang dan membangun arsitektur perangkat lunak modular, RESTful API, serta layanan mikro berkinerja tinggi.',
                    'Mengelola infrastruktur cloud, otomasi CI/CD, kontainerisasi, dan pemantauan keandalan sistem produksi.',
                    'Menerapkan pengujian perangkat lunak otomatis (automated testing) dan standar keamanan aplikasi web OWASP.',
                    'Memimpin tim pengembangan perangkat lunak dengan metodologi Agile/Scrum dan dokumentasi teknis terstruktur.',
                ],
                'career_prospects' => [
                    ['title' => 'Software Engineer / Architect', 'description' => 'Perancang sistem aplikasi enterprise pada perusahaan teknologi, perbankan, dan BUMN.'],
                    ['title' => 'Backend & Cloud Engineer', 'description' => 'Pengembang layanan API, manajemen basis data terdistribusi, dan infrastruktur awan.'],
                    ['title' => 'QA Automation & Security Tester', 'description' => 'Spesialis penjaminan mutu perangkat lunak otomatis dan audit keamanan aplikasi.'],
                    ['title' => 'DevOps & Site Reliability Engineer', 'description' => 'Pengelola otomasi deployment, orkestrasi kontainer, dan keandalan layanan digital.'],
                ],
                'supporting_facilities' => [
                    'Lab Rekayasa Perangkat Lunak: 40 workstation dual-monitor dengan spesifikasi pengembangan enterprise.',
                    'Lab Cloud & Keamanan Siber: klaster server lokal untuk simulasi kontainer, jaringan, dan uji penetrasi.',
                    'Ruang Kolaborasi Agile: area kerja tim mahasiswa dilengkapi papan proyek dan perangkat konferensi.',
                ],
                'certification' => 'Lulusan dibekali sertifikat uji kompetensi BNSP skema Pemrograman Web, Basis Data, dan Rekayasa Perangkat Lunak.',
                'image' => 'seed/prodi-trpl.png',
                'sort_order' => 5,
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::query()->updateOrCreate(
                ['name' => $program['name']],
                $program
            );
        }
    }
}
