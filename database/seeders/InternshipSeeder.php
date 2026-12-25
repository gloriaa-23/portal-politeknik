<?php

namespace Database\Seeders;

use App\Models\Internship;
use App\Models\Partner;
use Illuminate\Database\Seeder;

class InternshipSeeder extends Seeder
{
    public function run(): void
    {
        $benefitsStandard = [
            ['title' => 'Uang Saku Bulanan', 'description' => 'Kompensasi uang saku dan tunjangan makan selama masa magang berlangsung.'],
            ['title' => 'Mentoring Intensif', 'description' => 'Pendampingan langsung dari praktisi senior dan evaluasi berkala.'],
            ['title' => 'Sertifikat & Konversi SKS', 'description' => 'Sertifikat kompetensi industri resmi dan diakui sebagai konversi SKS praktik kerja.'],
            ['title' => 'Peluang Rekrutmen', 'description' => 'Kesempatan menjadi karyawan tetap bagi peserta dengan penilaian kinerja unggul.'],
        ];

        $internships = [
            [
                'partner' => 'PT Nusantara Cloud Indonesia',
                'title' => 'Backend Developer Intern',
                'location' => 'Jakarta Selatan (Hybrid)',
                'duration' => '6 Bulan',
                'deadline' => now()->addDays(36)->toDateString(),
                'status' => Internship::STATUS_OPEN,
                'application_url' => 'https://karier.nusantaracloud.co.id/magang/backend-developer-intern',
                'quota' => 4,
                'target_majors' => 'D3 TI / D4 TRPL',
                'description' => "Sebagai Backend Developer Intern di PT Nusantara Cloud Indonesia, Anda akan bergabung bersama tim Core Platform Engineering untuk merancang, mengembangkan, dan memelihara layanan API berkinerja tinggi yang digunakan oleh ribuan pelanggan korporat di Indonesia. Program magang ini dirancang untuk menjembatani teori perkuliahan vokasi dengan standar rekayasa perangkat lunak industri.\n\nMengembangkan dan mengoptimalkan endpoint RESTful API menggunakan PHP (Laravel 13) atau Node.js sesuai spesifikasi teknis tim produk.\nMerancang skema basis data relasional (PostgreSQL/MySQL), melakukan indexing query, serta menjaga integritas data aplikasi.\nMenulis unit test dan integration test otomatis serta berpartisipasi aktif dalam sesi code review mingguan bersama Senior Engineer.\nMenyusun dokumentasi teknis API (OpenAPI/Swagger) dan memantau performa layanan di lingkungan staging.",
                'requirements' => "Mahasiswa aktif Politeknik Cipta Teknologi program studi D3 Teknik Informatika atau D4 Teknologi Rekayasa Perangkat Lunak (minimal semester 5).\nMemahami konsep pemrograman berorientasi objek (OOP), struktur data, dan dasar pengembangan backend menggunakan PHP/Laravel atau JavaScript/Node.js.\nTerbiasa menggunakan query SQL dasar dan sistem kontrol versi Git dalam proyek kolaboratif.\nMemiliki kemampuan komunikasi yang baik, teliti, serta berkomitmen menyelesaikan program magang selama 6 bulan penuh.\nMelampirkan transkrip nilai sementara, daftar riwayat hidup (CV), dan portofolio proyek atau repositori GitHub.",
                'benefits' => [
                    ['title' => 'Uang Saku Bulanan', 'description' => 'Kompensasi uang saku dan tunjangan makan selama masa magang berlangsung.'],
                    ['title' => 'Mentoring Intensif', 'description' => 'Pendampingan langsung dari Senior Backend Engineer dan evaluasi berkala.'],
                    ['title' => 'Sertifikat & Konversi SKS', 'description' => 'Sertifikat kompetensi industri resmi dan diakui sebagai konversi SKS praktik kerja.'],
                    ['title' => 'Peluang Rekrutmen', 'description' => 'Kesempatan menjadi karyawan tetap bagi peserta dengan penilaian kinerja unggul.'],
                ],
            ],
            [
                'partner' => 'PT Manufaktur Presisi',
                'title' => 'Junior Automation Engineer',
                'location' => 'Kawasan Industri Cikarang',
                'duration' => '6 Bulan',
                'deadline' => now()->addDays(40)->toDateString(),
                'status' => Internship::STATUS_OPEN,
                'application_url' => 'https://karier.manufakturpresisi.co.id/magang/junior-automation-engineer',
                'quota' => 3,
                'target_majors' => 'D3 Elektro / D3 Mesin',
                'description' => "Sebagai Junior Automation Engineer Intern di PT Manufaktur Presisi, Anda akan mendukung tim rekayasa otomasi dalam perancangan, pemrograman, dan pemeliharaan sistem kendali produksi berbasis PLC dan robotik industri.\n\nMemprogram dan menguji logika kendali PLC pada lini produksi otomotif.\nMelakukan commissioning panel kendali dan integrasi sensor industri.\nMendukung analisis gangguan produksi serta perbaikan berkelanjutan.\nMenyusun dokumentasi teknis wiring diagram dan laporan pengujian.",
                'requirements' => "Mahasiswa aktif D3 Teknik Elektro atau D3 Teknik Mesin minimal semester 5.\nMemahami dasar sistem kendali PLC, pneumatik, dan instrumentasi industri.\nMampu membaca gambar teknik serta wiring diagram kelistrikan.\nBersedia bekerja dalam sistem shift di area produksi dengan standar K3.\nMelampirkan CV dan transkrip nilai terbaru.",
                'benefits' => $benefitsStandard,
            ],
            [
                'partner' => 'PT Daya Energi Prima',
                'title' => 'Electrical Panel Technician',
                'location' => 'Bandung, Jawa Barat',
                'duration' => '5 Bulan',
                'deadline' => now()->addDays(42)->toDateString(),
                'status' => Internship::STATUS_OPEN,
                'application_url' => 'https://karier.dayaenergiprima.co.id/magang/electrical-panel-technician',
                'quota' => 2,
                'target_majors' => 'D3 Teknik Elektro',
                'description' => "Sebagai Electrical Panel Technician Intern di PT Daya Energi Prima, Anda akan terlibat dalam perakitan, pengujian, dan pemeliharaan panel distribusi tenaga listrik untuk proyek efisiensi energi gedung dan industri.\n\nMerakit dan melakukan wiring panel distribusi tenaga listrik sesuai standar PUIL.\nMenguji fungsi proteksi, pengukuran, serta commissioning panel.\nMelakukan pemeliharaan preventif instalasi listrik pelanggan industri.\nMendokumentasikan hasil pengujian dan laporan keselamatan kerja.",
                'requirements' => "Mahasiswa aktif D3 Teknik Elektro minimal semester 5.\nMemahami rangkaian listrik tiga fasa, proteksi, dan standar PUIL.\nTerampil menggunakan alat ukur kelistrikan dan membaca wiring diagram.\nMenjunjung tinggi prosedur keselamatan kerja kelistrikan.\nMelampirkan CV dan transkrip nilai terbaru.",
                'benefits' => $benefitsStandard,
            ],
            [
                'partner' => 'KAP Finansia Mandiri',
                'title' => 'Junior Tax & Audit Intern',
                'location' => 'Surabaya Pusat',
                'duration' => '4 Bulan',
                'deadline' => now()->subDays(12)->toDateString(),
                'status' => Internship::STATUS_CLOSED,
                'application_url' => 'https://karier.finansiamandiri.co.id/magang/tax-audit-intern',
                'quota' => 2,
                'target_majors' => 'D3 Akuntansi',
                'description' => "Sebagai Junior Tax & Audit Intern di KAP Finansia Mandiri, Anda akan mendukung tim audit dan perpajakan dalam pemeriksaan laporan keuangan klien serta penyusunan dokumen kepatuhan pajak.\n\nMembantu pelaksanaan prosedur audit laporan keuangan klien.\nMenyiapkan kertas kerja audit dan rekonsiliasi akun.\nMenghitung dan memeriksa kepatuhan pelaporan pajak korporat.\nMenggunakan perangkat lunak akuntansi untuk pengolahan data transaksi.",
                'requirements' => "Mahasiswa aktif D3 Akuntansi minimal semester 5.\nMemahami siklus akuntansi, standar akuntansi, dan dasar perpajakan.\nTeliti, disiplin, serta mampu menjaga kerahasiaan data klien.\nMenguasai Microsoft Excel dan perangkat lunak akuntansi dasar.\nMelampirkan CV, transkrip nilai, dan sertifikat pendukung.",
                'benefits' => $benefitsStandard,
            ],
            [
                'partner' => 'PT Sinar Telekomunikasi',
                'title' => 'Network Operations Intern',
                'location' => 'Jakarta Pusat',
                'duration' => '6 Bulan',
                'deadline' => now()->addDays(30)->toDateString(),
                'status' => Internship::STATUS_OPEN,
                'application_url' => 'https://karier.sinartelekomunikasi.co.id/magang/network-operations-intern',
                'quota' => 3,
                'target_majors' => 'D3 TI / D3 Elektro',
                'description' => "Sebagai Network Operations Intern di PT Sinar Telekomunikasi, Anda akan bergabung dengan tim Pusat Operasi Jaringan (NOC) untuk memantau keandalan jaringan serat optik dan layanan data pelanggan korporat.\n\nMemantau performa jaringan dan menangani tiket gangguan tingkat pertama.\nMembantu konfigurasi perangkat router, switch, dan sistem transmisi serat optik.\nMelakukan dokumentasi topologi jaringan dan prosedur operasional standar.\nBerkoordinasi dengan tim lapangan saat penanganan gangguan layanan.",
                'requirements' => "Mahasiswa aktif D3 Teknik Informatika atau D3 Teknik Elektro minimal semester 5.\nMemahami dasar jaringan komputer, TCP/IP, dan perangkat jaringan.\nMemiliki minat pada teknologi serat optik dan operasi jaringan.\nBersedia mengikuti jadwal jaga NOC secara bergilir.\nMelampirkan CV dan transkrip nilai terbaru.",
                'benefits' => $benefitsStandard,
            ],
            [
                'partner' => 'PT Inovasi Sistem Cerdas',
                'title' => 'QA & Security Testing Intern',
                'location' => 'BSD City, Tangerang',
                'duration' => '6 Bulan',
                'deadline' => now()->addDays(35)->toDateString(),
                'status' => Internship::STATUS_OPEN,
                'application_url' => 'https://karier.inovasisistemcerdas.co.id/magang/qa-security-testing-intern',
                'quota' => 2,
                'target_majors' => 'D4 TRPL',
                'description' => "Sebagai QA & Security Testing Intern di PT Inovasi Sistem Cerdas, Anda akan merancang dan menjalankan pengujian otomatis serta audit keamanan aplikasi web untuk produk digital klien enterprise.\n\nMenyusun skenario uji fungsional dan otomatis untuk aplikasi web.\nMelakukan pengujian keamanan dasar berdasarkan panduan OWASP Top 10.\nMelaporkan temuan cacat perangkat lunak secara terstruktur kepada tim pengembang.\nMembantu peninjauan kode dari sisi kualitas dan keamanan.",
                'requirements' => "Mahasiswa aktif D4 Teknologi Rekayasa Perangkat Lunak minimal semester 5.\nMemahami konsep pengujian perangkat lunak dan dasar keamanan aplikasi web.\nTerbiasa dengan Git, API testing, dan minimal satu kerangka kerja otomatisasi uji.\nMemiliki kemampuan analisis dan komunikasi tertulis yang baik.\nMelampirkan CV, portofolio proyek, atau tautan repositori.",
                'benefits' => $benefitsStandard,
            ],
            [
                'partner' => 'PT Baja Karya Mandiri',
                'title' => 'CNC Production Intern',
                'location' => 'Karawang, Jawa Barat',
                'duration' => '6 Bulan',
                'deadline' => now()->addDays(45)->toDateString(),
                'status' => Internship::STATUS_OPEN,
                'application_url' => 'https://karier.bajakaryamandiri.co.id/magang/cnc-production-intern',
                'quota' => 4,
                'target_majors' => 'D3 Teknik Mesin',
                'description' => "Sebagai CNC Production Intern di PT Baja Karya Mandiri, Anda akan terlibat langsung dalam proses produksi komponen baja otomotif presisi menggunakan mesin CNC serta penerapan standar mutu manufaktur.\n\nMengoperasikan mesin bubut dan frais CNC sesuai work order produksi.\nMembaca gambar kerja dan memprogram jalur pemesinan sederhana.\nMelakukan inspeksi mutu dimensi komponen menggunakan alat ukur presisi.\nMenerapkan prosedur keselamatan kerja dan perawatan mesin harian.",
                'requirements' => "Mahasiswa aktif D3 Teknik Mesin minimal semester 5.\nMemahami dasar pemesinan CNC, gambar teknik, dan toleransi ukuran.\nTeliti, disiplin, dan mampu bekerja dalam tim produksi shift.\nMemiliki pemahaman K3 area bengkel dan lini produksi.\nMelampirkan CV dan transkrip nilai terbaru.",
                'benefits' => $benefitsStandard,
            ],
            [
                'partner' => 'PT Karya Logistik Terpadu',
                'title' => 'IoT Fleet System Intern',
                'location' => 'Jakarta Utara',
                'duration' => '5 Bulan',
                'deadline' => now()->subDays(20)->toDateString(),
                'status' => Internship::STATUS_CLOSED,
                'application_url' => 'https://karier.karyalogistikterpadu.co.id/magang/iot-fleet-system-intern',
                'quota' => 2,
                'target_majors' => 'D3 Elektro / D3 TI',
                'description' => "Sebagai IoT Fleet System Intern di PT Karya Logistik Terpadu, Anda akan membantu pengembangan dan pemeliharaan sistem pemantauan armada berbasis IoT untuk operasional logistik nasional.\n\nMemasang dan mengonfigurasi perangkat sensor GPS serta telemetri kendaraan.\nMemantau data armada pada dasbor pemantauan dan menganalisis anomali.\nMembantu pengembangan integrasi API antara perangkat dan sistem pergudangan.\nMenyusun dokumentasi instalasi dan troubleshooting perangkat.",
                'requirements' => "Mahasiswa aktif D3 Teknik Elektro atau D3 Teknik Informatika minimal semester 5.\nMemahami dasar mikrokontroler, sensor, dan konektivitas jaringan.\nMampu melakukan troubleshooting perangkat keras maupun perangkat lunak dasar.\nBersedia melakukan kunjungan lapangan ke gudang operasional.\nMelampirkan CV dan transkrip nilai terbaru.",
                'benefits' => $benefitsStandard,
            ],
            [
                'partner' => 'PT Sentosa Finansial Digital',
                'title' => 'ERP Accounting Analyst',
                'location' => 'Semarang, Jawa Tengah',
                'duration' => '6 Bulan',
                'deadline' => now()->addDays(48)->toDateString(),
                'status' => Internship::STATUS_OPEN,
                'application_url' => 'https://karier.sentosafinansialdigital.co.id/magang/erp-accounting-analyst',
                'quota' => 3,
                'target_majors' => 'D3 Akuntansi',
                'description' => "Sebagai ERP Accounting Analyst Intern di PT Sentosa Finansial Digital, Anda akan mendukung implementasi dan operasional modul keuangan sistem ERP untuk klien serta pelaporan pajak elektronik.\n\nMembantu konfigurasi modul buku besar, piutang, dan utang dalam sistem ERP.\nMenelaah data transaksi keuangan dan menyusun laporan rekonsiliasi.\nMendukung penyiapan dokumentasi pelaporan pajak elektronik.\nMembantu pelatihan pengguna atas fitur akuntansi sistem ERP.",
                'requirements' => "Mahasiswa aktif D3 Akuntansi minimal semester 5.\nMemahami siklus akuntansi dan konsep sistem informasi akuntansi.\nMenguasai Microsoft Excel serta memiliki minat pada sistem ERP.\nTeliti, komunikatif, dan mampu bekerja dalam tim lintas fungsi.\nMelampirkan CV dan transkrip nilai terbaru.",
                'benefits' => $benefitsStandard,
            ],
        ];

        $partnerIds = Partner::query()->pluck('id', 'name');

        foreach ($internships as $internship) {
            $partnerId = $partnerIds[$internship['partner']] ?? null;

            if (! $partnerId) {
                continue;
            }

            Internship::query()->updateOrCreate(
                ['title' => $internship['title'], 'partner_id' => $partnerId],
                [
                    'description' => $internship['description'],
                    'requirements' => $internship['requirements'],
                    'location' => $internship['location'],
                    'duration' => $internship['duration'],
                    'deadline' => $internship['deadline'],
                    'status' => $internship['status'],
                    'application_url' => $internship['application_url'],
                    'quota' => $internship['quota'],
                    'benefits' => $internship['benefits'],
                    'target_majors' => $internship['target_majors'],
                ]
            );
        }
    }
}
