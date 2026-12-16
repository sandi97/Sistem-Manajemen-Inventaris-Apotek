<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BatchObatController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PemasokController;
use App\Http\Controllers\PenggunaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('backend.login');
});

Route::get('backend/login', [LoginController::class, 'loginBackend'])->name('backend.login');
Route::post('backend/login', [LoginController::class, 'authenticateBackend'])
    ->middleware('throttle:login')
    ->name('backend.login.authenticate');

Route::middleware(['auth', 'account.active'])->prefix('backend')->name('backend.')->group(function () {
    Route::get('beranda', [BerandaController::class, 'berandaBackend'])->name('beranda');
    Route::post('logout', [LoginController::class, 'logoutBackend'])->name('logout');

    Route::get('pengguna', [PenggunaController::class, 'index'])
        ->middleware('permission:pengguna,SELECT')
        ->name('pengguna.index');
    Route::get('pengguna/create', [PenggunaController::class, 'create'])
        ->middleware('permission:pengguna,INSERT')
        ->name('pengguna.create');
    Route::post('pengguna', [PenggunaController::class, 'store'])
        ->middleware('permission:pengguna,INSERT')
        ->name('pengguna.store');
    Route::get('pengguna/{pengguna}/edit', [PenggunaController::class, 'edit'])
        ->middleware('permission:pengguna,UPDATE')
        ->name('pengguna.edit');
    Route::put('pengguna/{pengguna}', [PenggunaController::class, 'update'])
        ->middleware('permission:pengguna,UPDATE')
        ->name('pengguna.update');

    Route::get('obat', [ObatController::class, 'index'])
        ->middleware('permission:obat,SELECT')
        ->name('obat.index');
    Route::get('obat/create', [ObatController::class, 'create'])
        ->middleware('permission:obat,INSERT')
        ->name('obat.create');
    Route::post('obat', [ObatController::class, 'store'])
        ->middleware('permission:obat,INSERT')
        ->name('obat.store');
    Route::get('obat/{obat}/edit', [ObatController::class, 'edit'])
        ->middleware('permission:obat,UPDATE')
        ->name('obat.edit');
    Route::put('obat/{obat}', [ObatController::class, 'update'])
        ->middleware('permission:obat,UPDATE')
        ->name('obat.update');

    Route::get('lokasi', [LokasiController::class, 'index'])
        ->middleware('permission:lokasi_penyimpanan,SELECT')
        ->name('lokasi.index');
    Route::get('lokasi/create', [LokasiController::class, 'create'])
        ->middleware('permission:lokasi_penyimpanan,INSERT')
        ->name('lokasi.create');
    Route::post('lokasi', [LokasiController::class, 'store'])
        ->middleware('permission:lokasi_penyimpanan,INSERT')
        ->name('lokasi.store');
    Route::get('lokasi/{lokasi}/edit', [LokasiController::class, 'edit'])
        ->middleware('permission:lokasi_penyimpanan,UPDATE')
        ->name('lokasi.edit');
    Route::put('lokasi/{lokasi}', [LokasiController::class, 'update'])
        ->middleware('permission:lokasi_penyimpanan,UPDATE')
        ->name('lokasi.update');

    Route::get('pemasok', [PemasokController::class, 'index'])
        ->middleware('permission:pemasok,SELECT')
        ->name('pemasok.index');
    Route::get('pemasok/create', [PemasokController::class, 'create'])
        ->middleware('permission:pemasok,INSERT')
        ->name('pemasok.create');
    Route::post('pemasok', [PemasokController::class, 'store'])
        ->middleware('permission:pemasok,INSERT')
        ->name('pemasok.store');
    Route::get('pemasok/{pemasok}/edit', [PemasokController::class, 'edit'])
        ->middleware('permission:pemasok,UPDATE')
        ->name('pemasok.edit');
    Route::put('pemasok/{pemasok}', [PemasokController::class, 'update'])
        ->middleware('permission:pemasok,UPDATE')
        ->name('pemasok.update');

    Route::get('batch-obat', [BatchObatController::class, 'index'])
        ->middleware('permission:batch_obat,SELECT')
        ->name('batch-obat.index');
});
