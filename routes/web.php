<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\IzinController;
use App\Http\Controllers\AuthController;

// Halaman Utama / Welcome
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Grup Autentikasi Guest (Hanya bisa diakses jika belum login)
Route::middleware('guest')->group(function () {
    // Jalur Login Admin & Petugas
    Route::get('/login-admin', function () {
        return view('auth.login-admin');
    })->name('login.admin');
    
    Route::post('/login-admin', [AuthController::class, 'loginAdminProcess'])->name('login.admin.post');

    // Jalur Login Pegawai
    Route::get('/login-pegawai', function () {
        return view('auth.login-pegawai');
    })->name('login.pegawai');
    
    Route::post('/login-pegawai', [AuthController::class, 'loginPegawaiProcess'])->name('login.pegawai.post');
});

// Aksi Keluar Sistem (Logout)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Dashboard Utama (Admin / Petugas)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Halaman Dashboard Khusus Pegawai
Route::get('/dashboard-pegawai', function() {
    return view('dashboardpegawai');
})->name('dashboardpegawai');

// Rute Resource Aplikasi
Route::resource('users', UserController::class);
Route::resource('jabatan', JabatanController::class);
Route::resource('izin', IzinController::class);

// Rute Manajemen Absensi
Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
Route::post('/absensi-masuk', [AbsensiController::class, 'masuk'])->name('absensi.masuk');
Route::post('/absensi-pulang', [AbsensiController::class, 'pulang'])->name('absensi.pulang');