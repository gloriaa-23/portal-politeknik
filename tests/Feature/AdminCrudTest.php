<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Internship;
use App\Models\News;
use App\Models\Partner;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        Storage::fake('public');

        $this->admin = User::query()->where('is_admin', true)->firstOrFail();
    }

    public function test_all_admin_pages_render_successfully(): void
    {
        $program = StudyProgram::query()->firstOrFail();
        $partner = Partner::query()->firstOrFail();
        $internship = Internship::query()->firstOrFail();
        $news = News::query()->firstOrFail();
        $announcement = Announcement::query()->firstOrFail();
        $facility = Facility::query()->firstOrFail();

        $this->actingAs($this->admin);

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Dashboard');

        $this->get(route('admin.profile.edit'))->assertOk()->assertSee('Profil Institusi');

        $this->get(route('admin.program-studi.index'))->assertOk()->assertSee('Daftar Program Studi');
        $this->get(route('admin.program-studi.create'))->assertOk()->assertSee('Tambah Program Studi Baru');
        $this->get(route('admin.program-studi.edit', $program))->assertOk()->assertSee('Edit Program Studi');

        $this->get(route('admin.mitra-industri.index'))->assertOk()->assertSee('Direktori Mitra Industri');
        $this->get(route('admin.mitra-industri.create'))->assertOk()->assertSee('Tambah Mitra Industri');
        $this->get(route('admin.mitra-industri.edit', $partner))->assertOk()->assertSee('Edit Mitra');

        $this->get(route('admin.lowongan-magang.index'))->assertOk()->assertSee('Daftar Lowongan Magang');
        $this->get(route('admin.lowongan-magang.create'))->assertOk()->assertSee('Tambah Lowongan Magang');
        $this->get(route('admin.lowongan-magang.edit', $internship))->assertOk()->assertSee('Edit Lowongan');

        $this->get(route('admin.berita.index'))->assertOk()->assertSee('Daftar Berita');
        $this->get(route('admin.berita.create'))->assertOk()->assertSee('Tambah Berita Baru');
        $this->get(route('admin.berita.edit', $news))->assertOk()->assertSee('Edit Berita');

        $this->get(route('admin.pengumuman.index'))->assertOk()->assertSee('Daftar Pengumuman');
        $this->get(route('admin.pengumuman.create'))->assertOk()->assertSee('Tambah Pengumuman Baru');
        $this->get(route('admin.pengumuman.edit', $announcement))->assertOk()->assertSee('Edit Pengumuman');

        $this->get(route('admin.fasilitas.index'))->assertOk()->assertSee('Daftar Fasilitas');
        $this->get(route('admin.fasilitas.create'))->assertOk()->assertSee('Tambah Fasilitas Baru');
        $this->get(route('admin.fasilitas.edit', $facility))->assertOk()->assertSee('Edit Fasilitas');
    }

    public function test_admin_listings_support_search_and_filters(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.program-studi.index', ['q' => 'Informatika', 'jenjang' => 'D3']))
            ->assertOk()->assertSee('Teknik Informatika');

        $this->get(route('admin.mitra-industri.index', ['q' => 'Nusantara Cloud']))
            ->assertOk()->assertSee('PT Nusantara Cloud Indonesia')->assertDontSee('KAP Finansia Mandiri');

        $this->get(route('admin.lowongan-magang.index', ['status' => 'tersedia']))
            ->assertOk()->assertSee('Backend Developer Intern');

        $this->get(route('admin.berita.index', ['kategori' => 'Kemitraan Industri']))
            ->assertOk()->assertSee('Politeknik Cipta Teknologi Jalin Kerja Sama Strategis');

        $this->get(route('admin.pengumuman.index', ['kategori' => 'Beasiswa']))
            ->assertOk()->assertSee('Beasiswa');

        $this->get(route('admin.fasilitas.index', ['kategori' => 'Perpustakaan']))
            ->assertOk()->assertSee('Perpustakaan');
    }

    public function test_study_program_crud_and_validation(): void
    {
        $this->actingAs($this->admin);

        $payload = [
            'name' => 'Teknik Jaringan Komputer',
            'degree_level' => 'D3',
            'accreditation' => 'Baik Sekali',
            'duration_semesters' => 6,
            'credits' => 108,
            'degree_title' => 'A.Md.Kom.',
            'internship_scheme' => '1 Semester Industri',
            'short_description' => 'Program studi baru untuk pengujian.',
            'description' => 'Deskripsi lengkap program studi.',
            'competencies_text' => "Kompetensi A\nKompetensi B",
            'career_prospects_text' => "Network Engineer | Mengelola jaringan",
            'supporting_facilities_text' => "Lab Jaringan\nLab Server",
            'certification' => 'CCNA',
            'sort_order' => 9,
            'image' => UploadedFile::fake()->image('program.jpg', 800, 450),
        ];

        $this->post(route('admin.program-studi.store'), $payload)
            ->assertRedirect(route('admin.program-studi.index'))
            ->assertSessionHas('success');

        $program = StudyProgram::query()->where('name', 'Teknik Jaringan Komputer')->firstOrFail();
        $this->assertSame(['Kompetensi A', 'Kompetensi B'], $program->competencies);
        $this->assertSame('Network Engineer', $program->career_prospects[0]['title']);
        $this->assertNotNull($program->image);
        Storage::disk('public')->assertExists($program->image);

        $this->put(route('admin.program-studi.update', $program), array_merge($payload, [
            'name' => 'Teknik Jaringan Komputer Terapan',
            'image' => null,
            'remove_image' => '1',
        ]))->assertRedirect(route('admin.program-studi.index'))->assertSessionHas('success');

        $program->refresh();
        $this->assertSame('Teknik Jaringan Komputer Terapan', $program->name);
        $this->assertNull($program->image);

        $this->delete(route('admin.program-studi.destroy', $program))
            ->assertRedirect(route('admin.program-studi.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);

        $this->post(route('admin.program-studi.store'), ['name' => ''])
            ->assertSessionHasErrors(['name', 'degree_level', 'duration_semesters', 'short_description']);
    }

    public function test_partner_crud_logo_upload_and_delete_guard(): void
    {
        $this->actingAs($this->admin);

        $payload = [
            'name' => 'PT Mitra Uji Nusantara',
            'industry' => 'Teknologi Informasi',
            'location' => 'Bandung',
            'description' => 'Mitra pengujian untuk modul magang.',
            'website' => 'https://mitra-uji.example.id',
            'partnership_year' => 2025,
            'logo' => UploadedFile::fake()->image('logo.png', 300, 300),
        ];

        $this->post(route('admin.mitra-industri.store'), $payload)
            ->assertRedirect(route('admin.mitra-industri.index'))
            ->assertSessionHas('success');

        $partner = Partner::query()->where('name', 'PT Mitra Uji Nusantara')->firstOrFail();
        $this->assertNotNull($partner->logo);
        Storage::disk('public')->assertExists($partner->logo);

        $this->put(route('admin.mitra-industri.update', $partner), array_merge($payload, [
            'name' => 'PT Mitra Uji Nusantara Tbk',
            'logo' => null,
        ]))->assertRedirect(route('admin.mitra-industri.index'))->assertSessionHas('success');

        $partner->refresh();
        $this->assertSame('PT Mitra Uji Nusantara Tbk', $partner->name);
        $this->assertNotNull($partner->logo);

        $this->delete(route('admin.mitra-industri.destroy', $partner))
            ->assertRedirect(route('admin.mitra-industri.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('partners', ['id' => $partner->id]);

        $withInternships = Partner::query()->has('internships')->firstOrFail();
        $this->from(route('admin.mitra-industri.index'))
            ->delete(route('admin.mitra-industri.destroy', $withInternships))
            ->assertRedirect(route('admin.mitra-industri.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('partners', ['id' => $withInternships->id]);

        $this->post(route('admin.mitra-industri.store'), [
            'name' => 'Mitra Tidak Valid',
            'industry' => 'Industri Tidak Ada',
            'location' => 'Jakarta',
            'description' => 'Deskripsi',
            'website' => 'javascript:alert(1)',
        ])->assertSessionHasErrors(['industry', 'website']);
    }

    public function test_internship_crud_and_validation(): void
    {
        $this->actingAs($this->admin);

        $partner = Partner::query()->firstOrFail();

        $payload = [
            'partner_id' => $partner->id,
            'title' => 'Quality Assurance Intern',
            'description' => "Paragraf pembuka lowongan.\n\nMenulis skenario pengujian\nMelaporkan bug",
            'requirements' => "Mahasiswa aktif\nMenguasai dasar pengujian",
            'location' => 'Jakarta Selatan (Hybrid)',
            'duration' => '6 Bulan',
            'deadline' => now()->addMonth()->toDateString(),
            'status' => 'Tersedia',
            'application_url' => 'https://karier.example.id/magang/qa',
            'quota' => 3,
            'benefits_text' => "Uang Saku | Tunjangan bulanan\nSertifikat | Sertifikat magang",
            'target_majors' => 'D3 TI / D4 TRPL',
        ];

        $this->post(route('admin.lowongan-magang.store'), $payload)
            ->assertRedirect(route('admin.lowongan-magang.index'))
            ->assertSessionHas('success');

        $internship = Internship::query()->where('title', 'Quality Assurance Intern')->firstOrFail();
        $this->assertSame($partner->id, $internship->partner_id);
        $this->assertSame('Paragraf pembuka lowongan.', $internship->introText());
        $this->assertSame(['Menulis skenario pengujian', 'Melaporkan bug'], $internship->responsibilityList());
        $this->assertSame('Uang Saku', $internship->benefits[0]['title']);

        $this->put(route('admin.lowongan-magang.update', $internship), array_merge($payload, [
            'title' => 'QA Engineer Intern',
            'status' => 'Ditutup',
        ]))->assertRedirect(route('admin.lowongan-magang.index'))->assertSessionHas('success');

        $internship->refresh();
        $this->assertSame('QA Engineer Intern', $internship->title);
        $this->assertSame('Ditutup', $internship->status);

        $this->delete(route('admin.lowongan-magang.destroy', $internship))
            ->assertRedirect(route('admin.lowongan-magang.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('internships', ['id' => $internship->id]);

        $this->post(route('admin.lowongan-magang.store'), array_merge($payload, [
            'partner_id' => 999999,
            'deadline' => now()->subDay()->toDateString(),
            'application_url' => 'ftp://contoh.test',
            'status' => 'Status Salah',
        ]))->assertSessionHasErrors(['partner_id', 'deadline', 'application_url', 'status']);
    }

    public function test_news_crud_image_upload_and_validation(): void
    {
        $this->actingAs($this->admin);

        $payload = [
            'title' => 'Berita Pengujian CRUD',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan berita pengujian.',
            'content' => "Paragraf pertama.\n\n## Subjudul\n- Poin pertama",
            'author' => 'Humas Kampus',
            'published_at' => now()->toDateString(),
            'status' => 'Terbit',
            'image' => UploadedFile::fake()->image('berita.jpg', 1200, 675),
        ];

        $this->post(route('admin.berita.store'), $payload)
            ->assertRedirect(route('admin.berita.index'))
            ->assertSessionHas('success');

        $news = News::query()->where('title', 'Berita Pengujian CRUD')->firstOrFail();
        $this->assertNotNull($news->image);
        Storage::disk('public')->assertExists($news->image);

        $this->put(route('admin.berita.update', $news), array_merge($payload, [
            'title' => 'Berita Pengujian CRUD Diperbarui',
            'status' => 'Draft',
            'image' => null,
        ]))->assertRedirect(route('admin.berita.index'))->assertSessionHas('success');

        $news->refresh();
        $this->assertSame('Draft', $news->status);
        $this->assertNotNull($news->image);

        $this->delete(route('admin.berita.destroy', $news))
            ->assertRedirect(route('admin.berita.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('news', ['id' => $news->id]);

        $this->post(route('admin.berita.store'), [
            'title' => '',
            'category' => 'Kategori Salah',
            'content' => '',
            'published_at' => 'bukan-tanggal',
            'status' => 'Salah',
        ])->assertSessionHasErrors(['title', 'category', 'content', 'published_at', 'status']);
    }

    public function test_announcement_crud_attachment_upload_and_validation(): void
    {
        $this->actingAs($this->admin);

        $payload = [
            'title' => 'Pengumuman Pengujian CRUD',
            'number' => '001/PCT/UJI/2026',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan pengumuman.',
            'content' => 'Isi pengumuman pengujian.',
            'publisher' => 'Bagian Akademik',
            'published_at' => now()->toDateString(),
            'status' => 'Berlaku',
            'attachment' => UploadedFile::fake()->create('lampiran.pdf', 120, 'application/pdf'),
        ];

        $this->post(route('admin.pengumuman.store'), $payload)
            ->assertRedirect(route('admin.pengumuman.index'))
            ->assertSessionHas('success');

        $announcement = Announcement::query()->where('title', 'Pengumuman Pengujian CRUD')->firstOrFail();
        $this->assertNotNull($announcement->attachment);
        Storage::disk('public')->assertExists($announcement->attachment);

        $this->put(route('admin.pengumuman.update', $announcement), array_merge($payload, [
            'title' => 'Pengumuman Pengujian CRUD Diperbarui',
            'status' => 'Tidak Berlaku',
            'attachment' => null,
            'remove_attachment' => '1',
        ]))->assertRedirect(route('admin.pengumuman.index'))->assertSessionHas('success');

        $announcement->refresh();
        $this->assertSame('Tidak Berlaku', $announcement->status);
        $this->assertNull($announcement->attachment);

        $this->delete(route('admin.pengumuman.destroy', $announcement))
            ->assertRedirect(route('admin.pengumuman.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);

        $this->post(route('admin.pengumuman.store'), array_merge($payload, [
            'title' => '',
            'category' => 'Kategori Salah',
            'status' => 'Salah',
            'attachment' => UploadedFile::fake()->create('skrip.php', 10, 'application/x-php'),
        ]))->assertSessionHasErrors(['title', 'category', 'status', 'attachment']);
    }

    public function test_facility_crud_image_upload_and_validation(): void
    {
        $this->actingAs($this->admin);

        $payload = [
            'name' => 'Laboratorium Pengujian',
            'category' => 'Laboratorium Komputer',
            'building_location' => 'Gedung C, Lantai 1',
            'capacity' => '30 Mahasiswa',
            'description' => 'Fasilitas laboratorium untuk pengujian CRUD.',
            'sort_order' => 10,
            'image' => UploadedFile::fake()->image('fasilitas.webp', 1200, 750),
        ];

        $this->post(route('admin.fasilitas.store'), $payload)
            ->assertRedirect(route('admin.fasilitas.index'))
            ->assertSessionHas('success');

        $facility = Facility::query()->where('name', 'Laboratorium Pengujian')->firstOrFail();
        $this->assertNotNull($facility->image);
        Storage::disk('public')->assertExists($facility->image);

        $this->put(route('admin.fasilitas.update', $facility), array_merge($payload, [
            'name' => 'Laboratorium Pengujian Diperbarui',
            'image' => null,
            'remove_image' => '1',
        ]))->assertRedirect(route('admin.fasilitas.index'))->assertSessionHas('success');

        $facility->refresh();
        $this->assertSame('Laboratorium Pengujian Diperbarui', $facility->name);
        $this->assertNull($facility->image);

        $this->delete(route('admin.fasilitas.destroy', $facility))
            ->assertRedirect(route('admin.fasilitas.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);

        $this->post(route('admin.fasilitas.store'), [
            'name' => '',
            'category' => 'Kategori Salah',
            'description' => '',
            'image' => UploadedFile::fake()->create('dokumen.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors(['name', 'category', 'description', 'image']);
    }

    public function test_institution_profile_can_be_updated_with_director_photo_vision_and_missions(): void
    {
        $this->actingAs($this->admin);

        $payload = [
            'institution_name' => 'Politeknik Cipta Teknologi',
            'tagline' => 'Tagline Diperbarui',
            'founded_year' => 2015,
            'accreditation' => 'Unggul',
            'history' => 'Sejarah singkat institusi.',
            'address' => 'Jl. Pendidikan No. 1, Jakarta',
            'phone' => '(021) 555-0100',
            'partnership_phone' => '(021) 555-0101',
            'email' => 'info@politeknikciptateknologi.ac.id',
            'partnership_email' => 'mitra@politeknikciptateknologi.ac.id',
            'office_hours' => 'Senin–Jumat, 08.00–16.00 WIB',
            'website' => 'https://politeknikciptateknologi.ac.id',
            'instagram' => '@politeknikciptateknologi',
            'linkedin' => 'politeknik-cipta-teknologi',
            'youtube' => 'Politeknik Cipta Teknologi',
            'map_label' => 'Kampus Utama',
            'map_latitude' => '-6.200000',
            'map_longitude' => '106.816666',
            'director_name' => 'Dr. Ir. Direktur Pengujian, M.T.',
            'director_position' => 'Direktur Politeknik Cipta Teknologi',
            'director_period' => '2022–2026',
            'director_photo' => UploadedFile::fake()->image('direktur.jpg', 600, 800),
            'director_greeting_title' => 'Sambutan Direktur',
            'director_greeting_body' => "Paragraf pertama sambutan.\n\nParagraf kedua sambutan.",
            'director_education' => 'S3 Teknik Elektro',
            'director_expertise' => 'Sistem Kendali',
            'director_certification' => 'Sertifikasi Profesi',
            'vision' => 'Visi baru institusi untuk pengujian.',
            'missions_text' => "Misi pertama\nMisi kedua\nMisi ketiga",
        ];

        $this->put(route('admin.profile.update'), $payload)
            ->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('institution_profiles', [
            'institution_name' => 'Politeknik Cipta Teknologi',
            'tagline' => 'Tagline Diperbarui',
        ]);
        $this->assertDatabaseHas('director_messages', [
            'name' => 'Dr. Ir. Direktur Pengujian, M.T.',
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('vision_missions', [
            'type' => 'visi',
            'content' => 'Visi baru institusi untuk pengujian.',
        ]);
        $this->assertSame(3, \App\Models\VisionMission::query()->where('type', 'misi')->count());

        $this->put(route('admin.profile.update'), array_merge($payload, [
            'institution_name' => '',
            'director_name' => '',
            'director_greeting_body' => '',
            'vision' => '',
            'email' => 'bukan-email',
        ]))->assertSessionHasErrors(['institution_name', 'director_name', 'director_greeting_body', 'vision', 'email']);
    }
}
