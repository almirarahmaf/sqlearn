<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AvatarController;
use App\Http\Controllers\BadgeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\MissionController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\DatabaseTemplateController;
use App\Http\Controllers\StudentDatabaseController;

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

// Halaman khusus user yang belum login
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

    // Forgot password
    Route::get('/forgot-password', [ForgotPasswordController::class, 'create'])
        ->name('password.request');

    Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])
        ->name('password.email');

    // Reset Password
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('/reset-password', [ResetPasswordController::class, 'store'])
        ->name('password.reset.process');
});

// Halaman khusus pengguna yang sudah login
// Guru
Route::middleware(['auth', 'profile.completed', 'role:guru'])->group(function () {
    // Menampilakn dashboard guru
    Route::get('/dashboard/guru', function () {
        return view('dashboard-guru');
    })->name('dashboard.guru');

    // Menampilkan data siswa
    Route::get('/data-siswa', [StudentController::class, 'index'])
    ->name('data.siswa');

    // Menampilkan detail data siswa
    Route::get('/data-siswa/{student}/detail', [StudentController::class, 'show'])
    ->name('detail.data.siswa');

    // Menampilkan edit Data Siswa
    Route::get('/data-siswa/{student}/edit', [StudentController::class, 'edit'])
        ->name('edit.data.siswa');

    // Proses edit data siswa
    Route::put('/data-siswa/{student}', [StudentController::class, 'update'])
        ->name('update.data.siswa');

    // Hapus Data Siswa
    Route::delete('/data-siswa/{student}/hapus', [StudentController::class, 'destroy'])
        ->name('hapus.data.siswa');

    // Menampilkan data avatar
    Route::get('/avatar', [AvatarController::class, 'index'])
            ->name('avatar');

    // Menampilkan tambah avatar
    Route::get('/avatar/tambah', [AvatarController::class, 'create'])
    ->name('tambah.avatar');

    // Proses menambahkan avatar
    Route::post('/avatar/tambah', [AvatarController::class, 'store'])
        ->name('avatar.proses');
    
    // Menampilkan edit avatar
    Route::get('/avatar/{avatar}/edit', [AvatarController::class, 'edit'])
        ->name('edit.avatar');

    // Proses edit avatar
    Route::put('/avatar/{avatar}', [AvatarController::class, 'update'])
        ->name('update.avatar');

    // Hapus avatar
    Route::delete('/avatar/{avatar}/hapus', [AvatarController::class, 'destroy'])
        ->name('hapus.avatar');

    // Mengubah status avatar
    Route::patch('/avatar/{avatar}/status', [AvatarController::class, 'toggleStatus'])
        ->name('status.avatar');

    // Menampilkan data badge
    Route::get('/badge', [BadgeController::class, 'index'])
        ->name('badge');

    // Menampilkan tambah badge
    Route::get('/badge/tambah', [BadgeController::class, 'create'])
        ->name('tambah.badge');

    // Proses menambahkan badge
    Route::post('/badge/tambah', [BadgeController::class, 'store'])
        ->name('badge.proses');

    // Menampilkan edit badge
    Route::get('/badge/{badge}/edit', [BadgeController::class, 'edit'])
        ->name('edit.badge');

    // Proses edit badge
    Route::put('/badge/{badge}', [BadgeController::class, 'update'])
        ->name('update.badge');

    // Hapus badge
    Route::delete('/badge/{badge}/hapus', [BadgeController::class, 'destroy'])
        ->name('hapus.badge');

    // Menampilkan data course
    Route::get('/course', [CourseController::class, 'index'])
        ->name('course');

    // Menampilkan tambah course
    Route::get('/course/tambah', [CourseController::class, 'create'])
        ->name('tambah.course');

    // Proses menambahkan course
    Route::post('/course/tambah', [CourseController::class, 'store'])
        ->name('course.proses');

    // Menampilkan detail course
    Route::get('/course/{course}/detail', [CourseController::class, 'show'])
        ->name('detail.course');

    // Menampilkan edit course
    Route::get('/course/{course}/edit', [CourseController::class, 'edit'])
        ->name('edit.course');

    // Proses edit course
    Route::put('/course/{course}', [CourseController::class, 'update'])
        ->name('update.course');

    // Hapus course
    Route::delete('/course/{course}/hapus', [CourseController::class, 'destroy'])
        ->name('hapus.course');
    
    // Menampilkan tambah level
    Route::get('/course/{course}/level/tambah', [LevelController::class, 'create'])
        ->name('tambah.level');

    // Proses tambah level
    Route::post('/course/{course}/level/tambah', [LevelController::class, 'store'])
        ->name('level.proses');

    // Menampilkan detail level
    Route::get('/course/{course}/level/{level}/detail', [LevelController::class, 'show'])
        ->name('detail.level');

    // Menampilkan edit level
    Route::get('/course/{course}/level/{level}/edit', [LevelController::class, 'edit'])
        ->name('edit.level');
    
    // Proses edit level
    Route::put('/course/{course}/level/{level}', [LevelController::class, 'update'])
        ->name('update.level');

    // Hapus level
    Route::delete('/course/{course}/level/{level}/hapus', [LevelController::class, 'destroy'])
        ->name('hapus.level');

    // Menampilkan detail misi
    Route::get('/course/{course}/level/{level}/mission/{mission}/detail', [MissionController::class, 'show'])
        ->name('detail.mission');

    // Menampilkan edit misi
    Route::get('/course/{course}/level/{level}/mission/{mission}/edit', [MissionController::class, 'edit'])
        ->name('edit.mission');

    // Proses edit misi
    Route::put('/course/{course}/level/{level}/mission/{mission}', [MissionController::class, 'update'])
        ->name('update.mission');

    // Menampilkan evaluasi
    Route::get('/evaluasi', [EvaluationController::class, 'index'])
        ->name('evaluasi');

    // Menampilkan Form Tambah Evaluasi
    Route::get('/evaluasi/tambah', [EvaluationController::class, 'create'])
        ->name('tambah.evaluasi');

    // Menyimpan Evaluasi
    Route::post('/evaluasi/simpan', [EvaluationController::class, 'store'])
        ->name('simpan.evaluasi');
    
    // Menampilkan detail evaluasi
    Route::get('/evaluasi/{evaluation}/detail', [EvaluationController::class, 'show'])
        ->name('detail.evaluasi');

    // Menampilkan form edit evaluasi
    Route::get('/evaluasi/{evaluation}/edit', [EvaluationController::class, 'edit'])
        ->name('edit.evaluasi');

    // Memperbarui evaluasi
    Route::put('/evaluasi/{evaluation}/update', [EvaluationController::class, 'update'])
        ->name('update.evaluasi');
    
    // Menghapus evaluasi
    Route::delete('/evaluasi/{evaluation}/hapus', [EvaluationController::class, 'destroy'])
        ->name('hapus.evaluasi');

    // Publikasi / Batalkan Publikasi Evaluasi
    Route::patch('/evaluasi/{evaluation}/publikasi', [EvaluationController::class, 'togglePublish'])
        ->name('toggle.publish.evaluasi');

    // Menampilkan halaman tambah soal evaluasi
    Route::get('/evaluasi/{evaluation}/soal/tambah', [EvaluationController::class, 'createQuestion'])
        ->name('tambah.soal.evaluasi');

    // Menyimpan soal evaluasi
    Route::post('/evaluasi/{evaluation}/soal/simpan', [EvaluationController::class, 'storeQuestion'])
        ->name('simpan.soal.evaluasi');

    // Menampilkan form edit soal evaluasi
    Route::get('/evaluasi/{evaluation}/soal/{question}/edit', [EvaluationController::class, 'editQuestion'])
        ->name('edit.soal.evaluasi');

    // Memperbarui soal evaluasi
    Route::put('/evaluasi/{evaluation}/soal/{question}/update', [EvaluationController::class, 'updateQuestion'])
        ->name('update.soal.evaluasi');

    // Menghapus soal evaluasi
    Route::delete('/evaluasi/{evaluation}/soal/{question}/hapus', [EvaluationController::class, 'destroyQuestion'])
        ->name('hapus.soal.evaluasi');
    
    // Menampilkan Database
    Route::get('/database', [DatabaseTemplateController::class, 'index'])
        ->name('database');

    // Menampilkan tambah buku
    Route::get('/database/buku/tambah', [DatabaseTemplateController::class, 'createBuku'])
    ->name('tambah.database.buku');

    // Menyimpan data buku
    Route::post('/database/buku', [DatabaseTemplateController::class, 'storeBuku'])
    ->name('simpan.database.buku');

    // Menampilkan edit buku
    Route::get('/database/buku/{id}/edit', [DatabaseTemplateController::class, 'editBuku'])
        ->name('edit.database.buku');

    // Memperbarui data buku
    Route::put('/database/buku/{id}', [DatabaseTemplateController::class, 'updateBuku'])
        ->name('update.database.buku');

    // Menghapus data buku
    Route::delete('/database/buku/{id}/hapus', [DatabaseTemplateController::class, 'destroyBuku'])
        ->name('hapus.database.buku');
    
    // Menampilkan tambah pengunjung
    Route::get('/database/pengunjung/tambah', [DatabaseTemplateController::class, 'createPengunjung'])
        ->name('tambah.database.pengunjung');

    // Menyimpan data pengunjung
    Route::post('/database/pengunjung', [DatabaseTemplateController::class, 'storePengunjung'])
        ->name('simpan.database.pengunjung');

    // Menampilkan edit pengunjung
    Route::get('/database/pengunjung/{id}/edit', [DatabaseTemplateController::class, 'editPengunjung'])
        ->name('edit.database.pengunjung');

    // Memperbarui data pengunjung
    Route::put('/database/pengunjung/{id}', [DatabaseTemplateController::class, 'updatePengunjung'])
        ->name('update.database.pengunjung');

    // Menghapus data pengunjung
    Route::delete('/database/pengunjung/{id}/hapus', [DatabaseTemplateController::class, 'destroyPengunjung'])
        ->name('hapus.database.pengunjung');
});

// Siswa
Route::middleware(['auth', 'profile.completed', 'role:siswa'])->group(function () {
    // Menampilkan dashboard siswa
    Route::get('/dashboard/siswa', function () {
        return view('dashboard-siswa');
    })->name('dashboard.siswa');

    // Menampilkan daftar course siswa
    Route::get('/siswa/course', [CourseController::class, 'indexSiswa'])
        ->name('siswa.course');

    // Detail course siswa (lihat course)
    Route::get('/siswa/course/{course}', [CourseController::class, 'showSiswa'])
        ->name('siswa.detail.course');

    // Detail level siswa
    Route::get('/siswa/course/{course}/level/{level}', [CourseController::class, 'showLevelSiswa'])
        ->name('siswa.detail.level');
  
    // Menampilkan halaman sql editor
    Route::get('/siswa/editor', [StudentDatabaseController::class, 'editor'])
    ->name('siswa.editor');

    // Reset database siswa
    Route::post('/siswa/editor/reset', [StudentDatabaseController::class, 'reset'])
        ->name('siswa.reset.editor');

    // Menjalankan query SQL siswa
    Route::post('/siswa/editor/query', [StudentDatabaseController::class, 'runQuery'])
        ->name('siswa.run.editor');
});

// Guru dan Siswa
Route::middleware(['auth', 'profile.completed'])->group(function () {

    // Menampilkan halaman edit profile
    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('edit.profile');

    // Proses update profile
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

Route::get('/test-email', function () {
    Mail::raw('Halo! Ini adalah email pengujian dari SQLearn.', function ($message) {
        $message->to('almirarahma2004@gmail.com')
                ->subject('Tes Email SQLearn');
    });

    return 'Email berhasil dikirim!';
});