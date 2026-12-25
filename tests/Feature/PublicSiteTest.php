<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Internship;
use App\Models\News;
use App\Models\Partner;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_all_public_pages_return_successful_responses(): void
    {
        $program = StudyProgram::query()->firstOrFail();
        $internship = Internship::query()->firstOrFail();
        $news = News::query()->published()->firstOrFail();

        $this->get(route('home'))->assertOk()->assertSee('Membangun Generasi Kompeten dan Siap Industri');
        $this->get(route('profile'))->assertOk()->assertSee('Visi Institusi');
        $this->get(route('study-programs.index'))->assertOk()->assertSee($program->name);
        $this->get(route('study-programs.show', $program))->assertOk()->assertSee('Kompetensi Lulusan');
        $this->get(route('partners.index'))->assertOk()->assertSee('Mitra Industri');
        $this->get(route('internships.index'))->assertOk()->assertSee('Lowongan Magang');
        $this->get(route('internships.show', $internship))->assertOk()->assertSee($internship->title);
        $this->get(route('news.index'))->assertOk()->assertSee('Berita Kampus');
        $this->get(route('news.show', $news))->assertOk()->assertSee($news->title);
        $this->get(route('announcements.index'))->assertOk()->assertSee('Pengumuman Resmi');
        $this->get(route('facilities.index'))->assertOk()->assertSee('Fasilitas Kampus');
        $this->get(route('contact'))->assertOk()->assertSee('Kontak &amp; Lokasi Kampus', false);
    }

    public function test_partner_directory_can_be_searched_and_filtered_by_industry(): void
    {
        $this->get(route('partners.index', ['q' => 'Nusantara Cloud']))
            ->assertOk()
            ->assertSee('PT Nusantara Cloud Indonesia')
            ->assertDontSee('KAP Finansia Mandiri');

        $this->get(route('partners.index', ['kategori' => 'Akuntansi & Audit']))
            ->assertOk()
            ->assertSee('KAP Finansia Mandiri')
            ->assertDontSee('PT Nusantara Cloud Indonesia');

        $this->get(route('partners.index', ['q' => 'perusahaan-tidak-ada-xyz']))
            ->assertOk()
            ->assertSee('Mitra Industri Tidak Ditemukan');
    }

    public function test_internship_directory_can_be_filtered_by_keyword_partner_location_and_status(): void
    {
        $partner = Partner::query()->where('name', 'PT Nusantara Cloud Indonesia')->firstOrFail();
        $openInternship = Internship::query()->where('title', 'Backend Developer Intern')->firstOrFail();
        $closedInternship = Internship::query()->where('title', 'Junior Tax & Audit Intern')->firstOrFail();

        $this->get(route('internships.index', ['status' => 'tersedia']))
            ->assertOk()
            ->assertSee($openInternship->title)
            ->assertDontSee($closedInternship->title);

        $this->get(route('internships.index', ['status' => 'ditutup']))
            ->assertOk()
            ->assertSee($closedInternship->title)
            ->assertDontSee($openInternship->title);

        $this->get(route('internships.index', ['mitra' => $partner->id]))
            ->assertOk()
            ->assertSee($openInternship->title)
            ->assertDontSee('CNC Production Intern');

        $this->get(route('internships.index', ['lokasi' => 'Jakarta Pusat']))
            ->assertOk()
            ->assertSee('Network Operations Intern')
            ->assertDontSee($openInternship->title);

        $this->get(route('internships.index', ['q' => 'Backend Developer']))
            ->assertOk()
            ->assertSee($openInternship->title)
            ->assertDontSee('CNC Production Intern');
    }

    public function test_open_internship_detail_shows_apply_link_and_closed_internship_blocks_application(): void
    {
        $open = Internship::query()->where('title', 'Backend Developer Intern')->firstOrFail();
        $closed = Internship::query()->where('title', 'Junior Tax & Audit Intern')->firstOrFail();

        $this->get(route('internships.show', $open))
            ->assertOk()
            ->assertSee('Daftar Magang Sekarang')
            ->assertSee($open->application_url);

        $this->get(route('internships.show', $closed))
            ->assertOk()
            ->assertSee('Pendaftaran Ditutup')
            ->assertDontSee('Daftar Magang Sekarang')
            ->assertDontSee($closed->application_url);
    }

    public function test_news_directory_supports_search_and_category_filter_and_hides_drafts(): void
    {
        $news = News::query()->published()->firstOrFail();
        $draft = News::query()->where('status', 'Draft')->firstOrFail();

        $this->get(route('news.index', ['q' => 'Robotika']))
            ->assertOk()
            ->assertSee('Tim Robotika PCT')
            ->assertDontSee('Job Fair Vokasi');

        $this->get(route('news.index', ['kategori' => 'Kemitraan Industri']))
            ->assertOk()
            ->assertSee('Politeknik Cipta Teknologi Jalin Kerja Sama Strategis')
            ->assertDontSee('Tim Robotika PCT');

        $this->get(route('news.show', $news))->assertOk();
        $this->get(route('news.show', $draft))->assertNotFound();
    }

    public function test_announcements_and_facilities_support_category_filter(): void
    {
        $announcement = Announcement::query()->where('category', 'Beasiswa')->firstOrFail();

        $this->get(route('announcements.index', ['pengumuman' => $announcement->slug]))
            ->assertOk()
            ->assertSee($announcement->title);

        $this->get(route('announcements.index', ['kategori' => 'Beasiswa']))
            ->assertOk()
            ->assertSee($announcement->title)
            ->assertDontSee('Kalender Akademik &amp; Jadwal Pengisian', false);

        $facility = Facility::query()->where('category', 'Perpustakaan')->firstOrFail();

        $this->get(route('facilities.index', ['kategori' => 'Perpustakaan']))
            ->assertOk()
            ->assertSee($facility->name)
            ->assertDontSee('Bengkel Teknik Mesin &amp; Manufaktur CNC', false);
    }
}
