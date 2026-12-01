<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengaduan;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\AdminPengaduanController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\WargaAuthController;

// ======================================
// HALAMAN UTAMA
// ======================================

Route::get('/', function () {
    return view('welcome');
});

// ======================================
// REGISTER WARGA
// ======================================

Route::get('/register', [WargaAuthController::class, 'showRegister'])
    ->name('warga.register');

Route::post('/register', [WargaAuthController::class, 'register'])
    ->name('warga.register.store');

// ======================================
// LOGIN DAN LOGOUT WARGA
// ======================================

Route::get('/warga/login', [WargaAuthController::class, 'showLogin'])
    ->name('warga.login');

Route::post('/warga/login', [WargaAuthController::class, 'login'])
    ->name('warga.login.store');

Route::post('/warga/logout', [WargaAuthController::class, 'logout'])
    ->name('warga.logout');

// ======================================
// HALAMAN PENGADUAN (WAJIB LOGIN)
// ======================================

Route::middleware('auth')->group(function () {

    Route::get('/pengaduan', function () {
        return view('pengaduan');
    });

    Route::post('/pengaduan', [PengaduanController::class, 'store'])
        ->name('pengaduan.store');

});

// ======================================
// LOGIN ADMIN
// ======================================

Route::get('/login', [AdminAuthController::class, 'showLogin']);

Route::post('/login', [AdminAuthController::class, 'login']);

Route::post('/logout', [AdminAuthController::class, 'logout']);

// ======================================
// HALAMAN ADMIN
// ======================================

Route::middleware('admin')->group(function () {

    Route::get('/admin', [AdminPengaduanController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/export', [AdminPengaduanController::class, 'export'])
        ->name('admin.export');

    Route::get('/admin/pengaduan/{id}', [AdminPengaduanController::class, 'show'])
        ->name('admin.pengaduan.show');

    Route::put('/admin/pengaduan/{id}', [AdminPengaduanController::class, 'update'])
        ->name('admin.pengaduan.update');

    Route::delete('/admin/pengaduan/{id}', [AdminPengaduanController::class, 'destroy'])
        ->name('admin.pengaduan.destroy');

    Route::get('/profil-admin', [AdminAuthController::class, 'showProfile'])
        ->name('admin.profile');

    Route::put('/profil-admin', [AdminAuthController::class, 'updateProfile'])
        ->name('admin.profile.update');

    Route::put('/profil-admin/password', [AdminAuthController::class, 'updatePassword'])
        ->name('admin.password.update');
});

// ======================================
// CEK STATUS PENGADUAN (WAJIB LOGIN)
// ======================================

Route::middleware('auth')->group(function () {

    Route::get('/cek-status', function () {

        $pengaduans = Pengaduan::where('user_id', Auth::id())
            ->with('riwayatStatus')
            ->latest()
            ->get();

        return view('cek-status', compact('pengaduans'));
    });

});

// ======================================
// RIWAYAT PENGADUAN WARGA (WAJIB LOGIN)
// ======================================

Route::middleware('auth')->group(function () {

    Route::get('/riwayat', function () {

        $pengaduans = Pengaduan::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('riwayat', compact('pengaduans'));
    });

});