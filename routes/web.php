<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RegisterMasyarakatController;
use App\Http\Controllers\Masyarakat\DashboardController;
use App\Http\Controllers\Masyarakat\ProfilController;
use App\Http\Controllers\Masyarakat\HasilController;
use App\Http\Controllers\Masyarakat\DistribusiController;

// Registrasi masyarakat (tanpa login)
Route::get('/daftar', [RegisterMasyarakatController::class, 'create'])->name('register.masyarakat');
Route::post('/daftar', [RegisterMasyarakatController::class, 'store']);

// Landing masyarakat (publik)
Route::get('/masyarakat', function () {
    return view('masyarakat.landing');
})->name('masyarakat.landing');

// Route masyarakat (harus login + aktif + role masyarakat)
Route::middleware(['auth', 'verified'])->prefix('dashboard')->name('masyarakat.')->group(function () {


    Route::get('/',                [DashboardController::class, 'index'])->name('dashboard');

    // Profil
    Route::get('/profil',          [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil',          [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');

    // Hasil kelayakan SAW
    Route::get('/hasil',           [HasilController::class, 'index'])->name('hasil');

    // Riwayat distribusi
    Route::get('/distribusi',      [DistribusiController::class, 'index'])->name('distribusi');
});

Route::middleware(['web', 'auth', 'verified'])->prefix('admin')->group(function () {
    Route::get('/laporan/pdf/{jenis}', [\App\Http\Controllers\Admin\LaporanPdfController::class, 'cetak'])
        ->name('admin.laporan.pdf');
});

// Auth routes dari Breeze
require __DIR__.'/auth.php';
