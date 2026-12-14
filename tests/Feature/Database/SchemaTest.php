<?php

use Illuminate\Support\Facades\Schema;
use App\Models\ProfilSekolah;
use App\Models\KurikulumMateri;
use App\Models\Fasilitas;
use App\Models\Guru;
use App\Models\BeritaAgenda;
use App\Models\PrestasiSiswa;
use App\Models\TahunAjaran;
use App\Models\GelombangPpdb;
use App\Models\PendaftaranSiswa;
use App\Models\OrangTuaSiswa;
use App\Models\PembayaranPpdb;
use App\Models\User;

test('all 12 tables exist after migration', function () {
    $tables = [
        'users',
        'profil_sekolah',
        'kurikulum_materi',
        'fasilitas',
        'guru',
        'berita_agenda',
        'prestasi_siswa',
        'tahun_ajaran',
        'gelombang_ppdb',
        'pendaftaran_siswa',
        'orang_tua_siswa',
        'pembayaran_ppdb',
    ];

    foreach ($tables as $table) {
        expect(Schema::hasTable($table))->toBeTrue("Table {$table} should exist");
    }
})->group('us1', 'migrations');

test('models can be instantiated', function () {
    $models = [
        User::class,
        ProfilSekolah::class,
        KurikulumMateri::class,
        Fasilitas::class,
        Guru::class,
        BeritaAgenda::class,
        PrestasiSiswa::class,
        TahunAjaran::class,
        GelombangPpdb::class,
        PendaftaranSiswa::class,
        OrangTuaSiswa::class,
        PembayaranPpdb::class,
    ];

    foreach ($models as $model) {
        $instance = new $model();
        expect($instance)->toBeInstanceOf($model);
    }
})->group('us1', 'migrations');