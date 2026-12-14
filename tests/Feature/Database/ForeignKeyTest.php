<?php

use Illuminate\Support\Facades\DB;
use App\Models\PendaftaranSiswa;
use App\Models\OrangTuaSiswa;
use App\Models\TahunAjaran;
use App\Models\GelombangPpdb;

test('orang_tua_siswa has unique foreign key to pendaftaran_siswa with cascade delete', function () {
    $pendaftaran = PendaftaranSiswa::factory()->create();

    $orangTua = OrangTuaSiswa::factory()->create([
        'pendaftaran_id' => $pendaftaran->id,
    ]);

    // Verify relationship exists
    expect($orangTua->pendaftaran->id)->toBe($pendaftaran->id);

    // Force delete pendaftaran - should cascade delete orang_tua_siswa (hard delete)
    $pendaftaran->forceDelete();

    // orang_tua_siswa should be deleted due to cascade
    expect(OrangTuaSiswa::find($orangTua->id))->toBeNull();
})->group('us1', 'migrations');

test('pendaftaran_siswa foreign keys to tahun_ajaran and gelombang_ppdb restrict delete', function () {
    $tahunAjaran = TahunAjaran::factory()->create([
        'nama_tahun' => '2027/2028',
        'is_active' => true,
    ]);

    $gelombang = GelombangPpdb::factory()->create([
        'tahun_ajaran_id' => $tahunAjaran->id,
    ]);

    $pendaftaran = PendaftaranSiswa::factory()->create([
        'tahun_ajaran_id' => $tahunAjaran->id,
        'gelombang_id' => $gelombang->id,
    ]);

    // Try to delete tahun_ajaran - should fail due to restrict
    try {
        $tahunAjaran->delete();
        expect(true)->toBeFalse('Should have thrown exception for restrict delete');
    } catch (\Illuminate\Database\QueryException $e) {
        expect($e->getCode())->toBe('23000'); // Foreign key constraint violation
    }

    // Try to delete gelombang_ppdb - should fail due to restrict
    try {
        $gelombang->delete();
        expect(true)->toBeFalse('Should have thrown exception for restrict delete');
    } catch (\Illuminate\Database\QueryException $e) {
        expect($e->getCode())->toBe('23000');
    }
})->group('us1', 'migrations');