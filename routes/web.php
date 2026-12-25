<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\PublicSite;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/

Route::get('/', [PublicSite\HomeController::class, 'index'])->name('home');
Route::get('/profil', [PublicSite\ProfileController::class, 'index'])->name('profile');
Route::get('/program-studi', [PublicSite\StudyProgramController::class, 'index'])->name('study-programs.index');
Route::get('/program-studi/{studyProgram:slug}', [PublicSite\StudyProgramController::class, 'show'])->name('study-programs.show');
Route::get('/mitra-industri', [PublicSite\PartnerController::class, 'index'])->name('partners.index');
Route::get('/lowongan-magang', [PublicSite\InternshipController::class, 'index'])->name('internships.index');
Route::get('/lowongan-magang/{internship:slug}', [PublicSite\InternshipController::class, 'show'])->name('internships.show');
Route::get('/berita', [PublicSite\NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{news:slug}', [PublicSite\NewsController::class, 'show'])->name('news.show');
Route::get('/pengumuman', [PublicSite\AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/fasilitas', [PublicSite\FacilityController::class, 'index'])->name('facilities.index');
Route::get('/kontak', [PublicSite\ContactController::class, 'index'])->name('contact');

/*
|--------------------------------------------------------------------------
| Autentikasi Administrator
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'login'])->name('login.attempt');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');

        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('profil', [Admin\InstitutionProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profil', [Admin\InstitutionProfileController::class, 'update'])->name('profile.update');

        Route::resource('program-studi', Admin\StudyProgramController::class)
            ->except('show')
            ->parameters(['program-studi' => 'studyProgram']);

        Route::resource('mitra-industri', Admin\PartnerController::class)
            ->except('show')
            ->parameters(['mitra-industri' => 'partner']);

        Route::resource('lowongan-magang', Admin\InternshipController::class)
            ->except('show')
            ->parameters(['lowongan-magang' => 'internship']);

        Route::resource('berita', Admin\NewsController::class)
            ->except('show')
            ->parameters(['berita' => 'news']);

        Route::resource('pengumuman', Admin\AnnouncementController::class)
            ->except('show')
            ->parameters(['pengumuman' => 'announcement']);

        Route::resource('fasilitas', Admin\FacilityController::class)
            ->except('show')
            ->parameters(['fasilitas' => 'facility']);
    });
});
