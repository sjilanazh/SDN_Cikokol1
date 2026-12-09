<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfilSekolahController;
use App\Http\Controllers\Admin\LayananController as AdminLayananController;
use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\GaleriController;

Route::get('/', [LayananController::class, 'home'])->name('home');
Route::get('/tentang', [LayananController::class, 'about'])->name('about');
Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');
Route::get('/layanan/{id}', [LayananController::class, 'show'])->name('layanan.show');
Route::get('/kontak', [LayananController::class, 'contact'])->name('contact');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [ProfilSekolahController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilSekolahController::class, 'update'])->name('profil.update');

    Route::get('/layanan/cetak-pdf', [AdminLayananController::class, 'cetakPdf'])->name('layanan.pdf');
    Route::resource('layanan', AdminLayananController::class)->except(['show']);

    Route::get('/artikel/cetak-pdf', [ArtikelController::class, 'cetakPdf'])->name('artikel.pdf');
    Route::resource('artikel', ArtikelController::class)->except(['show']);

    Route::resource('galeri', GaleriController::class)->except(['show']);
});