<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\PotensiController;
use App\Http\Controllers\WisataController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TentangController as AdminTentangController;
use App\Http\Controllers\Admin\PotensiController as AdminPotensiController;
use App\Http\Controllers\Admin\WisataController as AdminWisataController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\ArtikelController as AdminArtikelController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\SitemapController;

// Halaman Utama (Home)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Tentang
Route::get('/tentang', [TentangController::class, 'index'])->name('tentang');

// Halaman Potensi
Route::get('/potensi', [PotensiController::class, 'index'])->name('potensi.index');
Route::get('/potensi/{potensi:slug}', [PotensiController::class, 'show'])->name('potensi.show');

// Halaman Wisata
Route::get('/wisata', [WisataController::class, 'index'])->name('wisata.index');
Route::get('/wisata/{wisata:slug}', [WisataController::class, 'show'])->name('wisata.show');

// Halaman Produk
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/{produk:slug}', [ProdukController::class, 'show'])->name('produk.show');

// Halaman Artikel
Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{artikel:slug}', [ArtikelController::class, 'show'])->name('artikel.show');

// Halaman Galeri
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// GRUP UNTUK SEMUA RUTE ADMIN
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Rute untuk Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rute untuk Manajemen Konten Website
    Route::get('/tentang', [AdminTentangController::class, 'edit'])->name('tentang.edit');
    Route::put('/tentang', [AdminTentangController::class, 'update'])->name('tentang.update');
    Route::resource('/potensi', AdminPotensiController::class)->names('potensi')->parameters(['potensi' => 'potensi']);
    Route::resource('/wisata', AdminWisataController::class)->names('wisata')->parameters(['wisata' => 'wisata']);
    Route::resource('/produk', AdminProdukController::class)->names('produk')->parameters(['produk' => 'produk']);
    Route::resource('/galeri', AdminGaleriController::class)->names('galeri')->parameters(['galeri' => 'galeri']);
    Route::resource('/artikel', AdminArtikelController::class)->names('artikel')->parameters(['artikel' => 'artikel']);

    // Rute untuk Manajemen Admin
    Route::resource('/users', AdminUserController::class)->names('users')->parameters(['users' => 'user']);
});

// Rute untuk Sitemap
Route::get('/sitemap.xml', [SitemapController::class, 'generate']);
