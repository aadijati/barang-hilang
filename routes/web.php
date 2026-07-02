<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\BarangSelesaiController;
use App\Http\Controllers\PencocokanController;

// ============================================================
// REDIRECT ROOT
// ============================================================
Route::get('/', fn() => redirect()->route('admin.login'));

// ============================================================
// LOGIN & LOGOUT ADMIN
// ============================================================
Route::get('/login', [AuthController::class, 'showLoginAdmin'])->name('admin.login');
Route::post('/login', [AuthController::class, 'loginAdmin'])->name('admin.login.post');
Route::post('/logout', [AuthController::class, 'logoutAdmin'])->name('admin.logout');

// ============================================================
// LOGIN & LOGOUT PELAPOR
// ============================================================
Route::get('/pelapor/login', [AuthController::class, 'showLoginPelapor'])->name('pelapor.login');
Route::post('/pelapor/login', [AuthController::class, 'loginPelapor'])->name('pelapor.login.post');
Route::post('/pelapor/logout', [AuthController::class, 'logoutPelapor'])->name('pelapor.logout');

// ============================================================
// HALAMAN PELAPOR (wajib login guard 'user')
// ============================================================
Route::middleware('auth:user')->prefix('pelapor')->name('pelapor.')->group(function () {

    // Form laporan
    Route::get('/laporan/form', [LaporanController::class, 'create'])->name('laporan.create');
    Route::post('/laporan/form', [LaporanController::class, 'store'])->name('laporan.store');
    Route::get('/laporan/sukses', [LaporanController::class, 'sukses'])->name('laporan.sukses');

});

// ============================================================
// HALAMAN ADMIN (wajib login guard 'admin')
// ============================================================
Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Laporan Masuk
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::patch('/laporan/{id}/status', [LaporanController::class, 'updateStatus'])->name('laporan.update-status');
    Route::put('/laporan/{id}', [LaporanController::class, 'update'])->name('laporan.update');
    Route::delete('/laporan/{id}', [LaporanController::class, 'destroy'])->name('laporan.destroy');

    // Pencocokan Barang
    Route::get('/pencocokan', [PencocokanController::class, 'index'])->name('pencocokan.index');
    Route::post('/pencocokan', [PencocokanController::class, 'store'])->name('pencocokan.store');
    Route::patch('/pencocokan/{id}/serahkan', [PencocokanController::class, 'serahkan'])->name('pencocokan.serahkan');
    Route::delete('/pencocokan/{id}', [PencocokanController::class, 'destroy'])->name('pencocokan.destroy');
    // AJAX routes
    Route::get('/pencocokan/detail/{id}', [PencocokanController::class, 'detail'])->name('pencocokan.detail');
    Route::get('/pencocokan/saran/{laporanHilangId}', [PencocokanController::class, 'saran'])->name('pencocokan.saran');

    // Barang Selesai
    Route::get('/barang-selesai', [BarangSelesaiController::class, 'index'])->name('barang-selesai.index');
    Route::put('/barang-selesai/{id}', [BarangSelesaiController::class, 'update'])->name('barang-selesai.update');
    Route::delete('/barang-selesai/{id}', [BarangSelesaiController::class, 'destroy'])->name('barang-selesai.destroy');
    Route::get('/barang-selesai/cetak-semua', [BarangSelesaiController::class, 'cetakSemua'])->name('barang-selesai.cetak-semua');
    Route::get('/barang-selesai/{id}/cetak', [BarangSelesaiController::class, 'cetak'])->name('barang-selesai.cetak');

});