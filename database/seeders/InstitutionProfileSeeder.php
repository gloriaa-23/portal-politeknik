<?php

namespace Database\Seeders;

use App\Models\DirectorMessage;
use App\Models\InstitutionProfile;
use App\Models\VisionMission;
use Illuminate\Database\Seeder;

class InstitutionProfileSeeder extends Seeder
{
    public function run(): void
    {
        InstitutionProfile::query()->updateOrCreate(
            ['id' => 1],
            [
                'institution_name' => 'Politeknik Cipta Teknologi',
                'tagline' => 'Pendidikan Vokasi & Kemitraan Industri',
                'founded_year' => 2008,
                'accreditation' => 'Unggul',
                'history' => "Didirikan pada tahun 2008 di Jakarta Selatan, Politeknik Cipta Teknologi lahir dari kebutuhan mendesak sektor industri manufaktur dan teknologi informasi nasional akan tenaga kerja terampil yang siap pakai.\n\nBerawal dari tiga program studi Diploma III, institusi ini terus berkembang dengan membangun laboratorium berstandar industri, membuka program Sarjana Terapan (D4), serta menjalin kemitraan magang bersama 48 perusahaan terkemuka.",
                'address' => 'Jl. Teknologi Raya No. 88, Kawasan Pendidikan Terpadu, Jakarta Selatan 12540, Indonesia',
                'phone' => '(021) 5890-4412',
                'partnership_phone' => '(021) 5890-4415',
                'email' => 'info@politeknikciptateknologi.ac.id',
                'partnership_email' => 'kemitraan@politeknikciptateknologi.ac.id',
                'office_hours' => 'Senin–Jumat, 08.00–16.00 WIB',
                'website' => 'politeknikciptatek.ac.id',
                'instagram' => '@politeknikciptatek',
                'linkedin' => 'Politeknik Cipta Teknologi',
                'youtube' => 'PCT Official Channel',
                'map_label' => 'Kawasan Pendidikan Terpadu Jakarta Selatan',
                'map_latitude' => "6°18'24\"S",
                'map_longitude' => "106°50'12\"E",
            ]
        );

        DirectorMessage::query()->updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Dr. Ir. Hendrawan Wijaya, M.T.',
                'position' => 'Direktur Politeknik Cipta Teknologi',
                'period' => '2022–2026',
                'photo' => 'seed/director.png',
                'greeting_title' => 'Sinergi Pendidikan Vokasi dan Kebutuhan Nyata Industri Nasional',
                'greeting_body' => "Selamat datang di Portal Resmi Politeknik Cipta Teknologi. Sebagai institusi pendidikan tinggi vokasi, kami berkomitmen mencetak lulusan yang tidak hanya menguasai landasan keilmuan, tetapi juga teruji dalam praktik kerja nyata di lingkungan industri.\n\nMelalui integrasi kurikulum berbasis proyek, fasilitas laboratorium berstandar industri, serta portal kemitraan dan lowongan magang terpadu, mahasiswa memperoleh akses langsung untuk mengembangkan kompetensi profesional sebelum memasuki dunia kerja.",
                'education' => 'S3 Teknik Industri',
                'expertise' => 'Sistem Manufaktur & Vokasi',
                'certification' => 'Asesor Kompetensi BNSP',
                'is_active' => true,
            ]
        );

        VisionMission::query()->where('type', VisionMission::TYPE_VISION)->delete();
        VisionMission::query()->create([
            'type' => VisionMission::TYPE_VISION,
            'content' => 'Menjadi politeknik unggulan bertaraf nasional yang menghasilkan sumber daya manusia vokasi berdaya saing tinggi, berintegritas, dan adaptif terhadap transformasi teknologi industri pada tahun 2030.',
            'sort_order' => 0,
        ]);

        VisionMission::query()->where('type', VisionMission::TYPE_MISSION)->delete();
        $missions = [
            'Menyelenggarakan pendidikan vokasi terapan berbasis kompetensi dengan porsi praktik laboratorium dan bengkel kerja sebesar 65%.',
            'Memperluas kemitraan strategis bersama sektor industri manufaktur, teknologi informasi, energi, dan keuangan untuk penempatan magang terstruktur.',
            'Mengembangkan penelitian terapan dan inovasi teknologi tepat guna yang memberikan solusi nyata bagi dunia usaha dan masyarakat.',
            'Menanamkan etika profesi, kepemimpinan, dan budaya kerja kolaboratif berstandar sertifikasi kompetensi nasional (BNSP).',
        ];

        foreach ($missions as $index => $mission) {
            VisionMission::query()->create([
                'type' => VisionMission::TYPE_MISSION,
                'content' => $mission,
                'sort_order' => $index + 1,
            ]);
        }
    }
}
