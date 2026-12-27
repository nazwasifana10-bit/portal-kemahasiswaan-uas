<?php

use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPageController::class, 'home'])->name('home');
Route::get('/profil', [PublicPageController::class, 'profile'])->name('profile');
Route::get('/program-studi', [PublicPageController::class, 'studyPrograms'])->name('study-programs');
Route::get('/fasilitas', [PublicPageController::class, 'facilities'])->name('facilities');
Route::get('/berita', [PublicPageController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [PublicPageController::class, 'newsShow'])->name('news.show');
