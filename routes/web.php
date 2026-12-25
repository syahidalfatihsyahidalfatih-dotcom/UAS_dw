<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\MaritimeCourseController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TrainingShipScheduleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route Halaman Publik
|--------------------------------------------------------------------------
| Semua route diberi nama agar mudah dipakai di Blade (route('...')).
*/

Route::get('/', [PublicPageController::class, 'home'])->name('home');

Route::get('/berita', [PublicPageController::class, 'postsIndex'])->name('posts.index');
Route::get('/berita/{slug}', [PublicPageController::class, 'postShow'])->name('posts.show');

Route::get('/pengumuman', [PublicPageController::class, 'announcementsIndex'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [PublicPageController::class, 'announcementShow'])->name('announcements.show');

Route::get('/visi-misi', [PublicPageController::class, 'visionMission'])->name('vision-mission');

Route::get('/program-studi', [PublicPageController::class, 'studyPrograms'])->name('study-programs.index');
Route::get('/fasilitas', [PublicPageController::class, 'facilities'])->name('facilities.index');

Route::get('/pelatihan-bahari', [PublicPageController::class, 'coursesIndex'])->name('courses.index');
Route::get('/pelatihan-bahari/{slug}', [PublicPageController::class, 'courseShow'])->name('courses.show');

Route::get('/jadwal-kapal-latih', [PublicPageController::class, 'schedulesIndex'])->name('schedules.index');

/*
|--------------------------------------------------------------------------
| Route Panel Admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.store');

    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Admin dan editor hanya boleh mengelola berita dan pengumuman.
        Route::middleware('role:admin,editor')->group(function () {
            Route::resource('posts', PostController::class)->except(['show']);
            Route::resource('announcements', AnnouncementController::class)->except(['show']);
        });

        // Modul khusus admin; editor mendapat 403 dari middleware role.
        Route::middleware('role:admin')->group(function () {
            Route::resource('study-programs', StudyProgramController::class)->except(['show']);
            Route::resource('facilities', FacilityController::class)->except(['show']);
            Route::resource('maritime-courses', MaritimeCourseController::class)->except(['show']);
            Route::resource('training-ship-schedules', TrainingShipScheduleController::class)->except(['show']);
            Route::resource('users', UserController::class)->except(['show']);

            Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        });
    });
});
