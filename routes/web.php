<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Master\AlatMusikController;
use App\Http\Controllers\Master\BiayaController;
use App\Http\Controllers\Master\HariController;
use App\Http\Controllers\Master\InstrukturController;
use App\Http\Controllers\Master\JamController;
use App\Http\Controllers\Master\RuanganController;
use App\Http\Controllers\Master\SiswaController;
use App\Http\Controllers\Transaksi\KelasController;
use App\Http\Controllers\Transaksi\LombaMusikController;
use App\Http\Controllers\Transaksi\PembayaranController;
use App\Http\Controllers\Transaksi\PenilaianController;
use App\Http\Controllers\Transaksi\SertifikatController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Data Master
    Route::prefix('master')->name('master.')->group(function () {
        Route::resource('instruktur', InstrukturController::class);
        Route::resource('siswa', SiswaController::class);
        Route::resource('alat-musik', AlatMusikController::class)->except(['show']);
        Route::resource('hari', HariController::class)->except(['show']);
        Route::resource('ruangan', RuanganController::class)->except(['show']);
        Route::resource('biaya', BiayaController::class)->except(['show']);
        Route::resource('jam', JamController::class)->except(['show']);
    });

    // Transaksi
    Route::prefix('transaksi')->name('transaksi.')->group(function () {
        Route::resource('kelas', KelasController::class);
        Route::resource('penilaian', PenilaianController::class)->except(['show']);
        Route::resource('pembayaran', PembayaranController::class);
        Route::get('sertifikat/{sertifikat}/pdf', [SertifikatController::class, 'pdf'])->name('sertifikat.pdf');
        Route::resource('sertifikat', SertifikatController::class);
        Route::resource('lomba', LombaMusikController::class)->except(['show']);
    });

    // Laporan
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/pdf', [LaporanController::class, 'pdf'])->name('pdf');
    });
});
