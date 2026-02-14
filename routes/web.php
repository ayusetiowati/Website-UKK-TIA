<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SiswaController;

/* ================= ADMIN CONTROLLERS ================= */
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SiswasController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\AspirasiController;
use App\Http\Controllers\Admin\FeedbackController;
use App\Http\Controllers\Admin\LaporanController;

/* ================= KEPSEK CONTROLLERS ================= */
use App\Http\Controllers\Kepsek\DashboardController as KepsekDashboardController;
use App\Http\Controllers\Kepsek\LaporanController as KepsekLaporanController;


/* =====================================================
| LANDING PAGE & SISWA
===================================================== */
Route::get('/', [SiswaController::class, 'index'])->name('siswa');
Route::post('/siswa/pengaduan', [SiswaController::class, 'store'])
    ->name('siswa.pengaduan.store');


/* =====================================================
| AUTH
===================================================== */
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');



/* =====================================================
| ADMIN
===================================================== */
Route::prefix('admin')->middleware('auth')->group(function () {

    /* ---------- Dashboard ---------- */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    /* ---------- Pengguna ---------- */
    Route::get('/pengguna', [UserController::class, 'index'])
        ->name('admin.pengguna');
    Route::post('/pengguna', [UserController::class, 'store'])
        ->name('admin.pengguna.store');
    Route::put('/pengguna/{id}', [UserController::class, 'update'])
        ->name('admin.pengguna.update');
    Route::delete('/pengguna/{id}', [UserController::class, 'destroy'])
        ->name('admin.pengguna.destroy');

    /* ---------- Siswa ---------- */
    Route::get('/siswa', [SiswasController::class, 'index'])
        ->name('admin.siswa');
    Route::post('/siswa', [SiswasController::class, 'store'])
        ->name('admin.siswa.store');
    Route::get('/siswa/{id}/edit', [SiswasController::class, 'edit'])
        ->name('admin.siswa.edit');
    Route::put('/siswa/{id}', [SiswasController::class, 'update'])
        ->name('admin.siswa.update');
    Route::delete('/siswa/{id}', [SiswasController::class, 'destroy'])
        ->name('admin.siswa.destroy');
    Route::post('/admin/siswa/import', [SiswasController::class, 'import'])->name('admin.siswa.import');


    /* ---------- Kategori ---------- */
    Route::get('/kategori', [KategoriController::class, 'index'])
        ->name('admin.kategori');
    Route::post('/kategori', [KategoriController::class, 'store'])
        ->name('admin.kategori.store');
    Route::put('/kategori/{id}', [KategoriController::class, 'update'])
        ->name('admin.kategori.update');
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])
        ->name('admin.kategori.destroy');

    /* ---------- Aspirasi ---------- */
    Route::get('/aspirasi', [AspirasiController::class, 'index'])
        ->name('admin.aspirasi.list');

    Route::get('/aspirasi/umpan-balik', [AspirasiController::class, 'umpanBalik'])
        ->name('admin.aspirasi.umpanbalik.list');

    Route::get('/aspirasi/histori', [AspirasiController::class, 'histori'])
        ->name('admin.aspirasi.histori');

    /* 🔴 DETAIL ASPIRASI (WAJIB UNTUK CARD CLICK) */
    Route::get('/aspirasi/{id}', [AspirasiController::class, 'show'])
        ->name('admin.aspirasi.show');

    /* ---------- Feedback ---------- */
    Route::post('/aspirasi/{id}/feedback', [AspirasiController::class, 'storeFeedback'])
        ->name('admin.feedback.store');

    /* ---------- Laporan ---------- */
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('admin.laporan');

    Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])
        ->name('admin.laporan.export.pdf');
});


/* =====================================================
| KEPALA SEKOLAH
===================================================== */
Route::prefix('kepsek')->middleware('auth')->group(function () {

    /* ---------- Dashboard ---------- */
    Route::get('/dashboard', [KepsekDashboardController::class, 'index'])
        ->name('kepsek.dashboard');

    /* ---------- Laporan ---------- */
    Route::get('/laporan', [KepsekLaporanController::class, 'index'])
        ->name('kepsek.laporan');

    Route::get('/laporan/export-pdf', [KepsekLaporanController::class, 'exportPdf'])
        ->name('kepsek.laporan.export.pdf');
});
