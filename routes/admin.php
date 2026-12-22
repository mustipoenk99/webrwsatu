<?php

use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\KasRwController;
use App\Http\Controllers\Admin\LayananSuratController;
use App\Http\Controllers\Admin\PengaduanController;
use App\Http\Controllers\Admin\PengurusController;
use App\Http\Controllers\Admin\RtController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UmkmController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UsulanController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Autentikasi & Panel Admin RW 01 (RBAC Multi-Level)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])
        ->middleware('throttle:6,1')
        ->name('register.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:super_admin,pengurus,ketua_rt'])
    ->group(function () {
        // Dashboard Analitik (semua peran admin)
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Pengajuan Surat & Verifikasi Berjenjang (Ketua RT terisolasi per RT via Policy)
        Route::get('/surat', [LayananSuratController::class, 'index'])->name('surat.index');
        Route::get('/surat/export-excel', [LayananSuratController::class, 'exportExcel'])->name('surat.export.excel');
        Route::get('/surat/export-pdf', [LayananSuratController::class, 'exportPdf'])->name('surat.export.pdf');
        Route::get('/surat/{surat}', [LayananSuratController::class, 'show'])->name('surat.show');
        Route::get('/surat/{surat}/cetak', [LayananSuratController::class, 'cetak'])->name('surat.cetak');
        Route::get('/surat/{surat}/dokumen', [LayananSuratController::class, 'downloadDokumen'])->name('surat.dokumen');
        Route::patch('/surat/{surat}/verify-rt', [LayananSuratController::class, 'verifyRt'])->name('surat.verify_rt');
        Route::patch('/surat/{surat}/process-rw', [LayananSuratController::class, 'processRw'])
            ->middleware('role:super_admin,pengurus')
            ->name('surat.process_rw');

        // Pengaduan Warga (Ketua RT dapat memantau aduan wilayahnya)
        Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/{pengaduan}', [PengaduanController::class, 'show'])->name('pengaduan.show');
        Route::patch('/pengaduan/{pengaduan}', [PengaduanController::class, 'update'])
            ->middleware('role:super_admin,pengurus')
            ->name('pengaduan.update');

        // Usulan Musrenbang (Lampiran IA) & RT Berkelas (Lampiran II) + Export Excel Form 2.3 / Form 1.3
        Route::get('/usulan/kamus', [UsulanController::class, 'kamus'])->name('usulan.kamus');
        Route::get('/usulan/export-excel', [UsulanController::class, 'exportExcel'])->name('usulan.export.excel');
        Route::patch('/usulan/{usulan}/status', [UsulanController::class, 'updateStatus'])
            ->middleware('role:super_admin,pengurus')
            ->name('usulan.update_status');
        Route::resource('usulan', UsulanController::class)->except(['show'])->parameters([
            'usulan' => 'usulan',
        ]);

        // Modul Konten, Galeri, Pengurus, UMKM & Kas RW (Super Admin RW & Pengurus/Bendahara)
        Route::middleware('role:super_admin,pengurus')->group(function () {
            Route::resource('berita', BeritaController::class)->except(['show'])->parameters([
                'berita' => 'berita',
            ]);
            Route::resource('galeri', GaleriController::class)->except(['show'])->parameters([
                'galeri' => 'galeri',
            ]);
            Route::resource('pengurus', PengurusController::class)->except(['show'])->parameters([
                'pengurus' => 'pengurus',
            ]);
            Route::resource('umkm', UmkmController::class)->except(['show'])->parameters([
                'umkm' => 'umkm',
            ]);

            Route::get('/kas/export-excel', [KasRwController::class, 'exportExcel'])->name('kas.export.excel');
            Route::get('/kas/export-pdf', [KasRwController::class, 'exportPdf'])->name('kas.export.pdf');
            Route::resource('kas', KasRwController::class)->except(['show'])->parameters([
                'kas' => 'kas',
            ]);
        });

        // Modul Khusus Super Admin RW (Manajemen RT, User Operator, & Pengaturan Website)
        Route::middleware('role:super_admin')->group(function () {
            Route::resource('rt', RtController::class)->except(['show'])->parameters([
                'rt' => 'rt',
            ]);
            Route::resource('users', UserController::class)->except(['show'])->parameters([
                'users' => 'user',
            ]);
            Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
            Route::put('/pengaturan', [SettingController::class, 'update'])->name('settings.update');
        });
    });
