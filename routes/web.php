<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KepsekController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InputAspirasiController;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporankepsekController;

/* ================= LANDING ================= */
Route::get('/', [LandingController::class, 'index'])->name('landing');

/* ================= AUTH ================= */
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'proses'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/* ================= INPUT ASPIRASI (SISWA) ================= */
Route::get('/inputaspirasi', [InputAspirasiController::class, 'index'])
    ->name('inputaspirasi.index');

Route::post('/inputaspirasi', [InputAspirasiController::class, 'store'])
    ->middleware('auth')
    ->name('inputaspirasi.store');

/* ================= ADMIN ================= */
Route::middleware(['auth', 'role:Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /* DASHBOARD */
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa');
    Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
    Route::put('/siswa/{nisn}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::delete('/siswa/{nisn}', [SiswaController::class, 'delete'])->name('siswa.delete');
    Route::post('/siswa/import', [SiswaController::class, 'importSiswa'])
    ->name('siswa.import');

        /* ================= ASPIRASI ================= */
    Route::prefix('aspirasi')->name('aspirasi.')->group(function () {

        // LIST ASPIRASI
        Route::get('/', [AspirasiController::class, 'index'])
            ->name('index');

        Route::get('/feedback', [AspirasiController::class, 'feedback'])
        ->name('feedback');

        Route::post('/{id}/feedback', [AspirasiController::class, 'storeFeedback'])
            ->name('feedbackStore');

        // RIWAYAT ASPIRASI
        Route::get('/riwayat', [AspirasiController::class, 'riwayat'])
            ->name('riwayat');
    });

    Route::get('/laporan/export-all-pdf', [LaporanController::class, 'exportAllPdf'])->name('laporan.exportAllPdf');
    Route::get('/laporan\export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.exportPdf');

        /* KATEGORI */
        Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori');
        Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
        Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori/{id}', [KategoriController::class, 'delete'])->name('kategori.delete');

        /* USER */
        Route::get('/user', [UserController::class, 'index'])->name('user');
        Route::post('/user', [UserController::class, 'store'])->name('user.store');
        Route::get('/user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
        Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
        Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');

        /* LAPORAN */
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan');

        /* CETAK PDF */
        Route::get('/aspirasi/{id}/cetak-pdf', [LaporanController::class, 'exportPdf'])
            ->name('aspirasi.cetakPdf');
    });

/* ================= KEPSEK ================= */
Route::middleware(['auth', 'role:Kepsek'])
    ->prefix('kepsek')
    ->name('kepsek.')
    ->group(function () {

        Route::get('/', [KepsekController::class, 'index'])
            ->name('dashboard');

        Route::get('/laporan', [LaporankepsekController::class, 'index'])
            ->name('laporan');

        // ✅ Export satu aspirasi
        Route::get('/laporan/export/{id}', [LaporankepsekController::class, 'exportPdf'])
            ->name('laporan.exportPdf');

        // ✅ Export semua aspirasi
        Route::get('/laporan/export-all/pdf', [LaporankepsekController::class, 'exportAllPdf'])
            ->name('laporan.exportAllPdf');
    });

