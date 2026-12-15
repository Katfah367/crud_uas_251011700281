<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Halaman Depan (Publik - dapat diakses tanpa login)
Route::get('/', [PublicController::class, 'index'])->name('home');

// Autentikasi (Login & Logout)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Halaman Pengelolaan Data Film Bioskop (Backend - wajib login)
Route::middleware('auth')->group(function () {
    Route::get('/films/export-pdf', [FilmController::class, 'exportPdf'])->name('films.export-pdf');
    Route::resource('films', FilmController::class);
});
