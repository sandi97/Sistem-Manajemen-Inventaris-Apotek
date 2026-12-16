<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BatchObatController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\KoreksiStokController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\ObatKeluarController;
use App\Http\Controllers\ObatMasukController;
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

    Route::get('obat-masuk', [ObatMasukController::class, 'index'])
        ->name('obat-masuk.index');
    Route::get('obat-masuk/create', [ObatMasukController::class, 'create'])
        ->middleware([
            'permission:obat_masuk,INSERT',
            'permission:detail_obat_masuk,INSERT',
            'permission:batch_obat,INSERT',
            'permission:obat,SELECT',
            'permission:pemasok,SELECT',
            'permission:lokasi_penyimpanan,SELECT',
        ])
        ->name('obat-masuk.create');
    Route::post('obat-masuk', [ObatMasukController::class, 'store'])
        ->middleware([
            'permission:obat_masuk,INSERT',
            'permission:detail_obat_masuk,INSERT',
            'permission:batch_obat,INSERT',
            'permission:obat,SELECT',
            'permission:pemasok,SELECT',
            'permission:lokasi_penyimpanan,SELECT',
        ])
        ->name('obat-masuk.store');
    Route::get('obat-masuk/{obatMasuk}', [ObatMasukController::class, 'show'])
        ->name('obat-masuk.show');

    Route::get('pos', [ObatKeluarController::class, 'create'])
        ->middleware([
            'can:apotek-pos',
            'permission:obat,SELECT',
            'permission:obat_keluar,INSERT',
            'permission:detail_obat_keluar,INSERT',
        ])
        ->name('pos');
    Route::get('obat-keluar', [ObatKeluarController::class, 'index'])
        ->name('obat-keluar.index');
    Route::post('obat-keluar', [ObatKeluarController::class, 'store'])
        ->middleware([
            'can:apotek-pos',
            'permission:obat,SELECT',
            'permission:obat_keluar,INSERT',
            'permission:detail_obat_keluar,INSERT',
        ])
        ->name('obat-keluar.store');
    Route::get('obat-keluar/{obatKeluar}/struk', [ObatKeluarController::class, 'receipt'])
        ->name('obat-keluar.receipt');

    Route::get('koreksi-stok/create', [KoreksiStokController::class, 'create'])
        ->middleware('permission:koreksi_stok,INSERT')
        ->name('koreksi-stok.create');
    Route::get('koreksi-stok', [KoreksiStokController::class, 'index'])
        ->name('koreksi-stok.index');
    Route::post('koreksi-stok', [KoreksiStokController::class, 'store'])
        ->middleware('permission:koreksi_stok,INSERT')
        ->name('koreksi-stok.store');
    Route::post('koreksi-stok/{koreksiStok}/keputusan', [KoreksiStokController::class, 'decide'])
        ->middleware('permission:koreksi_stok,UPDATE')
        ->name('koreksi-stok.decide');
    Route::get('koreksi-stok/{koreksiStok}', [KoreksiStokController::class, 'show'])
        ->name('koreksi-stok.show');

    Route::get('laporan/persediaan', [LaporanController::class, 'persediaan'])
        ->middleware('can:apotek-report-persediaan')
        ->name('laporan.persediaan');
    Route::get('laporan/penerimaan', [LaporanController::class, 'penerimaan'])
        ->middleware('can:apotek-report-penerimaan')
        ->name('laporan.penerimaan');
    Route::get('laporan/penjualan', [LaporanController::class, 'penjualan'])
        ->middleware('can:apotek-report-penjualan')
        ->name('laporan.penjualan');
    Route::get('laporan/koreksi-stok', [LaporanController::class, 'koreksi'])
        ->middleware('can:apotek-report-koreksi')
        ->name('laporan.koreksi');
    Route::get('audit', [LaporanController::class, 'audit'])
        ->middleware('can:apotek-report-audit')
        ->name('audit.index');
});
