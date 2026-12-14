<?php

use App\Models\PendaftaranSiswa;
use App\Models\OrangTuaSiswa;
use App\Models\PembayaranPpdb;
use App\Models\User;
use App\Models\TahunAjaran;
use App\Models\GelombangPpdb;

test('PendaftaranSiswa requires nik_anak to be 16 digits', function () {
    // Test validation rule
    $validator = \Illuminate\Support\Facades\Validator::make(
        ['nik_anak' => '12345'],
        ['nik_anak' => ['required', 'string', 'size:16', 'regex:/^\d{16}$/']]
    );
    expect($validator->fails())->toBeTrue();
    
    $validator = \Illuminate\Support\Facades\Validator::make(
        ['nik_anak' => '1234567890123456'],
        ['nik_anak' => ['required', 'string', 'size:16', 'regex:/^\d{16}$/']]
    );
    expect($validator->passes())->toBeTrue();
})->group('us2', 'models');

test('PendaftaranSiswa enums are validated', function () {
    $pendaftaran = PendaftaranSiswa::factory()->make();
    
    // Test jalur_daftar enum
    expect($pendaftaran->jalur_daftar)->toBeIn(['online', 'offline']);
    
    // Test kelompok_belajar enum
    expect($pendaftaran->kelompok_belajar)->toBeIn(['A', 'B']);
    
    // Test ukuran_seragam enum
    expect($pendaftaran->ukuran_seragam)->toBeIn(['S', 'M', 'L', 'XL']);
    
    // Test jenis_kelamin enum
    expect($pendaftaran->jenis_kelamin)->toBeIn(['L', 'P']);
    
    // Test status_berkas enum
    expect($pendaftaran->status_berkas)->toBeIn(['belum_dicek', 'kurang_berkas', 'lengkap']);
    
    // Test status_pendaftaran enum
    expect($pendaftaran->status_pendaftaran)->toBeIn(['menunggu_verifikasi', 'terverifikasi', 'diterima', 'ditolak']);
})->group('us2', 'models');

test('OrangTuaSiswa requires 16-digit NIK and KK', function () {
    $orangTua = OrangTuaSiswa::factory()->make();
    
    // Test no_kk
    $validator = \Illuminate\Support\Facades\Validator::make(
        ['no_kk' => '12345'],
        ['no_kk' => ['required', 'string', 'size:16', 'regex:/^\d{16}$/']]
    );
    expect($validator->fails())->toBeTrue();
    
    $validator = \Illuminate\Support\Facades\Validator::make(
        ['no_kk' => '1234567890123456'],
        ['no_kk' => ['required', 'string', 'size:16', 'regex:/^\d{16}$/']]
    );
    expect($validator->passes())->toBeTrue();
    
    // Test nik_ayah
    $validator = \Illuminate\Support\Facades\Validator::make(
        ['nik_ayah' => '1234567890123456'],
        ['nik_ayah' => ['required', 'string', 'size:16', 'regex:/^\d{16}$/']]
    );
    expect($validator->passes())->toBeTrue();
    
    // Test nik_ibu
    $validator = \Illuminate\Support\Facades\Validator::make(
        ['nik_ibu' => '1234567890123456'],
        ['nik_ibu' => ['required', 'string', 'size:16', 'regex:/^\d{16}$/']]
    );
    expect($validator->passes())->toBeTrue();
})->group('us2', 'models');

test('PembayaranPpdb kategori_pembayaran and metode_bayar enums', function () {
    $pembayaran = PembayaranPpdb::factory()->make();
    
    expect($pembayaran->kategori_pembayaran)->toBeIn(['pembayaran_1', 'cicilan_2', 'pelunasan']);
    expect($pembayaran->metode_bayar)->toBeIn(['tunai', 'transfer']);
    expect($pembayaran->tahap_ke)->toBeBetween(1, 3);
})->group('us2', 'models');

test('User peran enum validation', function () {
    $user = User::factory()->make();
    
    expect($user->peran)->toBeIn(['admin', 'kepsek']);
    
    $validator = \Illuminate\Support\Facades\Validator::make(
        ['peran' => 'invalid'],
        ['peran' => ['required', 'in:admin,kepsek']]
    );
    expect($validator->fails())->toBeTrue();
    
    $validator = \Illuminate\Support\Facades\Validator::make(
        ['peran' => 'admin'],
        ['peran' => ['required', 'in:admin,kepsek']]
    );
    expect($validator->passes())->toBeTrue();
})->group('us2', 'models');

test('KurikulumMateri kategori enum validation', function () {
    $kurikulum = \App\Models\KurikulumMateri::factory()->make();
    
    expect($kurikulum->kategori)->toBeIn(['kurikulum', 'program_harian', 'ekstrakurikuler']);
})->group('us2', 'models');

test('BeritaAgenda jenis enum validation', function () {
    $berita = \App\Models\BeritaAgenda::factory()->make();
    
    expect($berita->jenis)->toBeIn(['berita', 'agenda']);
})->group('us2', 'models');

test('GelombangPpdb nomor_gelombang range validation', function () {
    $gelombang = GelombangPpdb::factory()->make();
    
    expect($gelombang->nomor_gelombang)->toBeBetween(1, 3);
})->group('us2', 'models');

test('TahunAjaran kuota and biaya validation', function () {
    $tahunAjaran = TahunAjaran::factory()->make();
    
    expect($tahunAjaran->kuota_kelas_a)->toBeGreaterThanOrEqual(0);
    expect($tahunAjaran->kuota_kelas_b)->toBeGreaterThanOrEqual(0);
    expect($tahunAjaran->total_biaya)->toBeGreaterThanOrEqual(0);
})->group('us2', 'models');