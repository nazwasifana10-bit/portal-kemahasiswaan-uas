<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPageController::class, 'home'])->name('home');
Route::get('/profil', [PublicPageController::class, 'profile'])->name('profile');
Route::get('/program-studi', [PublicPageController::class, 'studyPrograms'])->name('study-programs');
Route::get('/fasilitas', [PublicPageController::class, 'facilities'])->name('facilities');
Route::get('/berita', [PublicPageController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [PublicPageController::class, 'newsShow'])->name('news.show');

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

        Route::middleware('role:admin')
            ->get('/pengguna', [UserController::class, 'index'])
            ->name('users.index');
    });
