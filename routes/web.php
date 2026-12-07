<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LayananController;

Route::get('/', [LayananController::class, 'home'])->name('home');
Route::get('/tentang', [LayananController::class, 'about'])->name('about');
Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');
Route::get('/layanan/{id}', [LayananController::class, 'show'])->name('layanan.show');
Route::get('/kontak', [LayananController::class, 'contact'])->name('contact');
