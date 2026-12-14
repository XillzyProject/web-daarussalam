<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Kepsek\DashboardController as KepsekDashboardController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

// ============================================
// PUBLIC ROUTE CONTRACTS (Constitution III)
// These 5 routes are immutable integration boundaries
// with the public frontend. DO NOT MODIFY signatures.
// ============================================

// Home page
Route::get('/', function () {
    return view('welcome');
});

// Registration list (public view)
Route::get('/daftar', function () {
    abort(501, 'Public registration list - implemented by frontend team');
})->name('public.daftar.index');

// Submit registration (public)
Route::post('/daftar', function () {
    abort(501, 'Public registration submit - implemented by frontend team');
})->name('public.daftar.store');

// Submit status check (public)
Route::post('/cek-status', function () {
    abort(501, 'Public status check submit - implemented by frontend team');
})->name('public.cek-status.store');

// Check registration by token (public)
Route::get('/cek-status/token/{no}', function (string $no) {
    abort(501, 'Public status check by token - implemented by frontend team');
})->where('no', '[0-9]+')->name('public.cek-status.token');

// ============================================
// ADMIN ROUTES (Operator TU - role: admin)
// ============================================

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Placeholder routes for future features
    Route::resource('pendaftaran', \App\Http\Controllers\Admin\PendaftaranController::class)->except(['show']);
    Route::resource('pembayaran', \App\Http\Controllers\Admin\PembayaranController::class)->except(['show']);
    Route::resource('tahun-ajaran', \App\Http\Controllers\Admin\TahunAjaranController::class)->except(['show']);
    Route::resource('gelombang', \App\Http\Controllers\Admin\GelombangController::class)->except(['show']);
    Route::resource('guru', \App\Http\Controllers\Admin\GuruController::class)->except(['show']);
    Route::resource('berita-agenda', \App\Http\Controllers\Admin\BeritaAgendaController::class)->except(['show']);
    Route::get('profil-sekolah/edit', [\App\Http\Controllers\Admin\ProfilSekolahController::class, 'edit'])->name('profil-sekolah.edit');
    Route::put('profil-sekolah', [\App\Http\Controllers\Admin\ProfilSekolahController::class, 'update'])->name('profil-sekolah.update');
});

// ============================================
// KEPSEK ROUTES (Kepala Sekolah - role: kepsek)
// ============================================

Route::middleware(['auth', 'role:kepsek'])->prefix('kepsek')->name('kepsek.')->group(function () {
    Route::get('/dashboard', [KepsekDashboardController::class, 'index'])->name('dashboard');
    
    // Placeholder routes for future features
    Route::resource('pendaftaran', \App\Http\Controllers\Kepsek\PendaftaranController::class)->except(['show']);
    Route::resource('prestasi', \App\Http\Controllers\Kepsek\PrestasiController::class)->except(['show']);
    Route::resource('berita-agenda', \App\Http\Controllers\Kepsek\BeritaAgendaController::class)->except(['show']);
    Route::resource('kurikulum', \App\Http\Controllers\Kepsek\KurikulumController::class)->except(['show']);
    Route::resource('fasilitas', \App\Http\Controllers\Kepsek\FasilitasController::class)->except(['show']);
    Route::get('profil-sekolah/edit', [\App\Http\Controllers\Kepsek\ProfilSekolahController::class, 'edit'])->name('profil-sekolah.edit');
    Route::put('profil-sekolah', [\App\Http\Controllers\Kepsek\ProfilSekolahController::class, 'update'])->name('profil-sekolah.update');
});