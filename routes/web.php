<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\UserAccess;

// Landing page
Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/dashboard-guru');
    }

    return view('index');
})->name('home');

// Halaman khusus pengunjung yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'loginValidation'])
        ->name('login.process');
});

// Halaman khusus pengguna yang sudah login
// Dashboard Guru
Route::middleware(['auth', 'role:guru'])->group(function () {
    Route::get('/dashboard-guru', function () {
        return view('dashboard-guru');
    })->name('dashboard.guru');
});

// Dashboard Siswa
Route::middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/dashboard-siswa', function () {
        return view('dashboard-siswa');
    })->name('dashboard.siswa');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


