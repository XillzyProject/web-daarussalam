<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Kepsek\DashboardController as KepsekDashboardController;
use App\Http\Controllers\Kepsek\CmsSummaryController;
use App\Http\Controllers\Public\PublicHomeController;
use App\Http\Controllers\Public\PublicRegistrationController;
use App\Http\Controllers\Public\PublicStatusController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

// ============================================
// PUBLIC ROUTE CONTRACTS (Constitution III)
// These 5 routes are immutable integration boundaries
// with the public frontend. DO NOT MODIFY signatures.
// ============================================

// Home page
Route::get('/', [PublicHomeController::class, 'index'])->name('public.home');

// Registration form (public)
Route::get('/daftar', [PublicRegistrationController::class, 'create'])->name('public.daftar.index');

// Submit registration (public) - shared rate limit
Route::post('/daftar', [PublicRegistrationController::class, 'store'])
    ->name('public.daftar.store')
    ->middleware('throttle:public');

// Submit status check (public) - shared rate limit
Route::post('/cek-status', [PublicStatusController::class, 'check'])
    ->name('public.cek-status.store')
    ->middleware('throttle:public');

// Check registration by token (public) - shared rate limit
Route::get('/cek-status/token/{no}', [PublicStatusController::class, 'token'])
    ->where('no', '[A-Za-z0-9-]+')
    ->name('public.cek-status.token')
    ->middleware('throttle:public');

// ============================================
// ADMIN ROUTES (Operator TU - role: admin)
// ============================================

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('fasilitas', \App\Http\Controllers\Admin\FasilitasController::class)->except(['show']);
    Route::resource('kurikulum-materi', \App\Http\Controllers\Admin\KurikulumMateriController::class)->except(['show']);
    Route::resource('prestasi-siswa', \App\Http\Controllers\Admin\PrestasiSiswaController::class)->except(['show']);
    Route::get('quota/{tahun_ajaran}/edit', [\App\Http\Controllers\Admin\QuotaController::class, 'edit'])->name('quota.edit');
    Route::put('quota/{tahun_ajaran}', [\App\Http\Controllers\Admin\QuotaController::class, 'update'])->name('quota.update');
    
    Route::resource('tahun-ajaran', \App\Http\Controllers\Admin\TahunAjaranController::class)->except(['show']);
    Route::resource('gelombang', \App\Http\Controllers\Admin\GelombangController::class)->only(['index','edit','update']);
    Route::resource('guru', \App\Http\Controllers\Admin\GuruController::class)->except(['show']);
    Route::resource('berita-agenda', \App\Http\Controllers\Admin\BeritaAgendaController::class)->except(['show']);
    Route::get('profil-sekolah/edit', [\App\Http\Controllers\Admin\ProfilSekolahController::class, 'edit'])->name('profil-sekolah.edit');
    Route::put('profil-sekolah', [\App\Http\Controllers\Admin\ProfilSekolahController::class, 'update'])->name('profil-sekolah.update');
    Route::post('profil-sekolah', [\App\Http\Controllers\Admin\ProfilSekolahController::class, 'store'])->name('profil-sekolah.store');
    Route::delete('profil-sekolah', [\App\Http\Controllers\Admin\ProfilSekolahController::class, 'destroy'])->name('profil-sekolah.destroy');

    // Export routes
    Route::get('tahun-ajaran/{tahun_ajaran}/pendaftaran/{pendaftaran}/pdf', [ExportController::class, 'registrationForm'])->name('tahun-ajaran.pendaftaran.pdf');
    Route::get('tahun-ajaran/{tahun_ajaran}/pendaftaran/pdf', [ExportController::class, 'registrationListPdf'])->name('tahun-ajaran.pendaftaran.list.pdf');
    Route::get('tahun-ajaran/{tahun_ajaran}/pendaftaran/excel', [ExportController::class, 'registrationListExcel'])->name('tahun-ajaran.pendaftaran.list.excel');

    // Payment management - redirects to active tahun ajaran pendaftaran list
    Route::get('pembayaran', function () {
        $activeYear = \App\Models\TahunAjaran::where('is_active', true)->first();
        if ($activeYear) {
            return redirect()->route('admin.tahun-ajaran.index');
        }
        return redirect()->route('admin.tahun-ajaran.index')->with('warning', 'Tidak ada tahun ajaran aktif');
    })->name('pembayaran.index');
});

// ============================================
// KEPSEK ROUTES (Kepala Sekolah - role: kepsek)
// ============================================

Route::middleware(['auth', 'role:kepsek'])->prefix('kepsek')->name('kepsek.')->group(function () {
    Route::get('/dashboard', [KepsekDashboardController::class, 'index'])->name('dashboard');
    
    Route::get('cms/profil-sekolah', [CmsSummaryController::class, 'profilSekolah'])->name('cms.profil-sekolah');
    Route::get('cms/guru', [CmsSummaryController::class, 'guru'])->name('cms.guru');
    Route::get('cms/fasilitas', [CmsSummaryController::class, 'fasilitas'])->name('cms.fasilitas');
    Route::get('cms/berita-agenda', [CmsSummaryController::class, 'beritaAgenda'])->name('cms.berita-agenda');
    Route::get('cms/kurikulum-materi', [CmsSummaryController::class, 'kurikulumMateri'])->name('cms.kurikulum-materi');
    Route::get('cms/prestasi-siswa', [CmsSummaryController::class, 'prestasiSiswa'])->name('cms.prestasi-siswa');

    Route::get('profil-sekolah/edit', fn () => abort(403))->name('profil-sekolah.edit');
    Route::put('profil-sekolah', fn () => abort(403))->name('profil-sekolah.update');
});



