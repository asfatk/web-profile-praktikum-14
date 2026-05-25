<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ProfileController;

// ======================================================
// RUTE UMUM NON-AUTENTIKASI
// ======================================================

Route::get('/', function () {
    return view('welcome');
});

Route::get('/beranda', function () {
    return view('user.beranda');
});

Route::get('/tentang', function () {
    return view('user.tentang');
});

// ======================================================
// DETAIL BERITA FRONTEND (PUBLIC)
// ======================================================

Route::get('/berita/{slug}', [ArticleController::class, 'show'])
    ->name('articles.show');

// ======================================================
// AUTENTIKASI BAWAAN LARAVEL UI
// ======================================================

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
    ->name('home');

// ======================================================
// RUTE ADMIN (HARUS LOGIN)
// ======================================================

Route::middleware(['auth'])->group(function () {

    // DASHBOARD ADMIN
    Route::get('/admin/dashboard', function () {

        return view('admin.dashboard');

    })->name('admin.dashboard');

    // ==================================================
    // CRUD PENGGUNA
    // ==================================================

    Route::resource('/admin/users', UserController::class);

    // ==================================================
    // CRUD KATEGORI
    // ==================================================

    Route::resource('/admin/categories', CategoryController::class);

    // ==================================================
    // CRUD TAG
    // ==================================================

    Route::resource('/admin/tags', TagController::class);

    // ==================================================
    // CRUD ARTIKEL / BERITA
    // ==================================================

    Route::resource('/admin/articles', ArticleController::class);

    // ==================================================
    // PROFIL PENULIS
    // ==================================================

    Route::get('/admin/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::post('/admin/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

});