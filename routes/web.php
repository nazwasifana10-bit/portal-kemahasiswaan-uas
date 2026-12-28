<?php

use App\Http\Controllers\Admin\ClubController;
use App\Http\Controllers\Admin\ClubEventController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

Route::get('/_cek-env', fn () => response()->json([
    'key_len' => strlen((string) config('filesystems.disks.s3.key')),
    'secret_len' => strlen((string) config('filesystems.disks.s3.secret')),
    'bucket' => config('filesystems.disks.s3.bucket'),
    'endpoint_set' => filled(config('filesystems.disks.s3.endpoint')),
    'region' => config('filesystems.disks.s3.region'),
    'media_disk' => config('portal.media_disk'),
]));

Route::get('/', [PublicPageController::class, 'home'])->name('home');
Route::get('/profil', [PublicPageController::class, 'profile'])->name('profile');
Route::get('/program-studi', [PublicPageController::class, 'studyPrograms'])->name('study-programs');
Route::get('/fasilitas', [PublicPageController::class, 'facilities'])->name('facilities');
Route::get('/berita', [PublicPageController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [PublicPageController::class, 'newsShow'])->name('news.show');
Route::get('/ukm', [PublicPageController::class, 'clubsIndex'])->name('clubs.index');
Route::get('/ukm/{slug}', [PublicPageController::class, 'clubsShow'])->name('clubs.show');
Route::get('/agenda', [PublicPageController::class, 'agendaIndex'])->name('agenda.index');
Route::get('/agenda/{slug}', [PublicPageController::class, 'agendaShow'])->name('agenda.show');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'create'])->name('login');
    Route::post('/admin/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin,editor'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        // Modul yang dapat diakses Admin dan Editor.
        Route::controller(PostController::class)->group(function () {
            Route::prefix('berita')->name('berita.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{post}/edit', 'edit')->name('edit');
                Route::put('/{post}', 'update')->name('update');
                Route::delete('/{post}', 'destroy')->name('destroy');
            });

            Route::prefix('pengumuman')->name('pengumuman.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{post}/edit', 'edit')->name('edit');
                Route::put('/{post}', 'update')->name('update');
                Route::delete('/{post}', 'destroy')->name('destroy');
            });
        });

        // Modul khusus Admin.
        Route::middleware('role:admin')->group(function () {
            Route::prefix('hero-slider')->name('hero-slides.')->controller(HeroSlideController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{heroSlide}/edit', 'edit')->name('edit');
                Route::put('/{heroSlide}', 'update')->name('update');
                Route::delete('/{heroSlide}', 'destroy')->name('destroy');
            });

            Route::prefix('halaman')->name('pages.')->controller(PageController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{page}/edit', 'edit')->name('edit');
                Route::put('/{page}', 'update')->name('update');
                Route::delete('/{page}', 'destroy')->name('destroy');
            });

            Route::prefix('program-studi')->name('study-programs.')->controller(StudyProgramController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{studyProgram}/edit', 'edit')->name('edit');
                Route::put('/{studyProgram}', 'update')->name('update');
                Route::delete('/{studyProgram}', 'destroy')->name('destroy');
            });

            Route::prefix('fasilitas')->name('facilities.')->controller(FacilityController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{facility}/edit', 'edit')->name('edit');
                Route::put('/{facility}', 'update')->name('update');
                Route::delete('/{facility}', 'destroy')->name('destroy');
            });

            Route::prefix('testimoni')->name('testimonials.')->controller(TestimonialController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{testimonial}/edit', 'edit')->name('edit');
                Route::put('/{testimonial}', 'update')->name('update');
                Route::delete('/{testimonial}', 'destroy')->name('destroy');
            });

            Route::prefix('tautan')->name('site-links.')->controller(SiteLinkController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{siteLink}/edit', 'edit')->name('edit');
                Route::put('/{siteLink}', 'update')->name('update');
                Route::delete('/{siteLink}', 'destroy')->name('destroy');
            });

            Route::prefix('ukm')->name('clubs.')->controller(ClubController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{club}/edit', 'edit')->name('edit');
                Route::put('/{club}', 'update')->name('update');
                Route::delete('/{club}', 'destroy')->name('destroy');
            });

            Route::prefix('kegiatan-ukm')->name('club-events.')->controller(ClubEventController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{clubEvent}/edit', 'edit')->name('edit');
                Route::put('/{clubEvent}', 'update')->name('update');
                Route::delete('/{clubEvent}', 'destroy')->name('destroy');
            });

            Route::prefix('pengguna')->name('users.')->controller(UserController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{user}/edit', 'edit')->name('edit');
                Route::put('/{user}', 'update')->name('update');
                Route::delete('/{user}', 'destroy')->name('destroy');
            });
        });
    });
