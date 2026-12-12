<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

use App\Http\Middleware\UserAccess;
use App\Http\Middleware\EnsureProfileCompleted;

// Landing page
Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'guru') {
            return redirect()->route('dashboard.guru');
        }

        if (Auth::user()->role === 'siswa') {
            return redirect()->route('dashboard.siswa');
        }
    }

    return view('index');
})->name('home');

// Halaman khusus pengunjung yang belum login
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'loginValidation'])
        ->name('login.process');

    // Register
    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'registerProcess'])
        ->name('register.process');
});

// Halaman khusus pengguna yang sudah login
// Dashboard Guru
Route::middleware(['auth', 'profile.completed', 'role:guru'])->group(function () {
    Route::get('/dashboard/guru', function () {
        return view('dashboard-guru');
    })->name('dashboard.guru');
});

// Siswa
Route::middleware(['auth', 'profile.completed', 'role:siswa'])->group(function () {
    // Menampilkan dashboard siswa
    Route::get('/dashboard/siswa', function () {
        return view('dashboard-siswa');
    })->name('dashboard.siswa');

    // Menampilkan halaman edit profile
    Route::get('/profile/edit', [ProfileController::class, 'edit'])
    ->name('edit.profile');

    //Proses update profile
    Route::put('/profile/update', [ProfileController::class, 'update'])
    ->name('profile.update');

    // Proses update password

    Route::put('/password/update', [ProfileController::class, 'updatePassword'])
        ->name('update.password');

});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Halaman pelengkapan profil
Route::middleware('auth')->group(function () {
    Route::get('/profile/complete', [ProfileController::class, 'complete'])
        ->name('profile.complete');

    Route::post('/profile/complete', [ProfileController::class, 'store'])
    ->name('profile.store');
});
