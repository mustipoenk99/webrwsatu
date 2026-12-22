<?php

use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PortalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Publik Portal Resmi RW 01
|--------------------------------------------------------------------------
*/
Route::name('public.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/profil-rw', [PortalController::class, 'profil'])->name('profil');

    Route::get('/berita', [PortalController::class, 'berita'])->name('berita.index');
    Route::get('/berita/{slug}', [PortalController::class, 'beritaShow'])->name('berita.show');

    Route::get('/transparansi-keuangan', [PortalController::class, 'keuangan'])->name('keuangan');
    Route::get('/transparansi-keuangan/pdf', [PortalController::class, 'keuanganPdf'])->name('keuangan.pdf');
    Route::get('/umkm-warga', [PortalController::class, 'umkm'])->name('umkm');

    Route::get('/layanan-pengaduan', [PortalController::class, 'layanan'])->name('layanan');
    Route::post('/layanan-pengaduan/surat', [PortalController::class, 'storeSurat'])
        ->middleware(['auth', 'throttle:10,1'])
        ->name('layanan.surat.store');
    Route::get('/layanan-pengaduan/surat/{surat}/cetak', [PortalController::class, 'cetakSurat'])
        ->middleware('auth')
        ->name('layanan.surat.cetak');
    Route::post('/layanan-pengaduan/aduan', [PortalController::class, 'storePengaduan'])
        ->middleware('throttle:10,1')
        ->name('layanan.aduan.store');

    Route::get('/usulan-musrenbang', [PortalController::class, 'usulan'])->name('usulan');
    Route::post('/usulan-musrenbang', [PortalController::class, 'storeUsulan'])
        ->middleware(['auth', 'throttle:20,1'])
        ->name('usulan.store');
    Route::get('/usulan-musrenbang/export-excel', [PortalController::class, 'exportUsulanExcel'])
        ->name('usulan.export.excel');

    Route::get('/kontak', [PortalController::class, 'kontak'])->name('kontak');
});
