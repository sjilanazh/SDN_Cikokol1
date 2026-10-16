<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;

Route::get('/', [ProjectController::class, 'home'])->name('home');
Route::get('/tentang', [ProjectController::class, 'about'])->name('about');
Route::get('/project', [ProjectController::class, 'index'])->name('project.index');
Route::get('/project/{id}', [ProjectController::class, 'show'])->name('project.show'); 
Route::get('/kontak', [ProjectController::class, 'contact'])->name('contact');