<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RouteIntegrityTest extends TestCase
{
    /**
     * @return array<int, string>
     */
    private function expectedRouteNames(): array
    {
        return [
            // Publik
            'home', 'profile',
            'study-programs.index', 'study-programs.show',
            'partners.index',
            'internships.index', 'internships.show',
            'news.index', 'news.show',
            'announcements.index',
            'facilities.index',
            'contact',
            // Autentikasi administrator
            'admin.login', 'admin.login.attempt', 'admin.logout',
            // Dashboard & profil
            'admin.dashboard', 'admin.profile.edit', 'admin.profile.update',
            // Program studi
            'admin.program-studi.index', 'admin.program-studi.create', 'admin.program-studi.store',
            'admin.program-studi.edit', 'admin.program-studi.update', 'admin.program-studi.destroy',
            // Mitra industri
            'admin.mitra-industri.index', 'admin.mitra-industri.create', 'admin.mitra-industri.store',
            'admin.mitra-industri.edit', 'admin.mitra-industri.update', 'admin.mitra-industri.destroy',
            // Lowongan magang
            'admin.lowongan-magang.index', 'admin.lowongan-magang.create', 'admin.lowongan-magang.store',
            'admin.lowongan-magang.edit', 'admin.lowongan-magang.update', 'admin.lowongan-magang.destroy',
            // Berita
            'admin.berita.index', 'admin.berita.create', 'admin.berita.store',
            'admin.berita.edit', 'admin.berita.update', 'admin.berita.destroy',
            // Pengumuman
            'admin.pengumuman.index', 'admin.pengumuman.create', 'admin.pengumuman.store',
            'admin.pengumuman.edit', 'admin.pengumuman.update', 'admin.pengumuman.destroy',
            // Fasilitas
            'admin.fasilitas.index', 'admin.fasilitas.create', 'admin.fasilitas.store',
            'admin.fasilitas.edit', 'admin.fasilitas.update', 'admin.fasilitas.destroy',
        ];
    }

    public function test_all_expected_named_routes_are_registered(): void
    {
        $registered = collect(Route::getRoutes()->getRoutes())
            ->map(fn ($route) => $route->getName())
            ->filter()
            ->values()
            ->all();

        foreach ($this->expectedRouteNames() as $name) {
            $this->assertContains($name, $registered, "Route [$name] tidak terdaftar.");
        }
    }

    public function test_no_english_admin_route_names_remain(): void
    {
        $registered = collect(Route::getRoutes()->getRoutes())
            ->map(fn ($route) => (string) $route->getName())
            ->filter()
            ->all();

        foreach (['admin.news.', 'admin.announcements.', 'admin.facilities.', 'admin.partners.', 'admin.internships.', 'admin.study-programs.'] as $prefix) {
            $matches = array_values(array_filter($registered, fn ($name) => str_starts_with($name, $prefix)));
            $this->assertSame([], $matches, "Masih ada nama route berbahasa Inggris dengan awalan [$prefix].");
        }
    }

    public function test_every_view_referenced_by_controllers_exists(): void
    {
        $controllerFiles = glob(app_path('Http/Controllers/*/*.php')) ?: [];

        foreach ($controllerFiles as $file) {
            $source = file_get_contents($file) ?: '';
            if (preg_match_all("/view\(\s*'([^']+)'/", $source, $matches)) {
                foreach ($matches[1] as $viewName) {
                    $this->assertTrue(
                        view()->exists($viewName),
                        "View [$viewName] yang dirujuk oleh ".basename($file).' tidak ditemukan.'
                    );
                }
            }
        }
    }
}
