<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AuthController;

// ====================
//   HALAMAN UTAMA
// ====================
Route::view('/', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');

// ====================
//   DASHBOARD (BUTUH LOGIN)
// ====================
Route::middleware('auth')->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// ====================
//   AUTH (LOGIN / REGISTER / LOGOUT)
// ====================
// Hanya guest yang boleh akses login dan register
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.attempt');
});

// Logout hanya untuk user login
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ====================
//   MENU BUKU (PUBLIC)
// ====================
Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
Route::get('/buku/{id}', [BukuController::class, 'show'])->name('buku.detail');

// ====================
//   CRUD MAHASISWA (BUTUH LOGIN)
// ====================
Route::middleware('auth')->group(function () {
    Route::resource('mahasiswa', MahasiswaController::class);
});
