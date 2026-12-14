<?php

use App\Models\PendaftaranSiswa;
use App\Models\OrangTuaSiswa;
use App\Models\PembayaranPpdb;

test('PendaftaranSiswa soft delete excludes from default scope', function () {
    $pendaftaran = PendaftaranSiswa::factory()->create();
    $id = $pendaftaran->id;
    
    // Should exist in default scope
    expect(PendaftaranSiswa::find($id))->not->toBeNull();
    
    // Soft delete
    $pendaftaran->delete();
    
    // Should NOT exist in default scope
    expect(PendaftaranSiswa::find($id))->toBeNull();
    
    // Should exist with withTrashed
    expect(PendaftaranSiswa::withTrashed()->find($id))->not->toBeNull();
    
    // Should exist with onlyTrashed
    expect(PendaftaranSiswa::onlyTrashed()->find($id))->not->toBeNull();
})->group('us2', 'models');

test('PendaftaranSiswa soft delete preserves relationships', function () {
    $pendaftaran = PendaftaranSiswa::factory()->create();
    $orangTua = OrangTuaSiswa::factory()->create(['pendaftaran_id' => $pendaftaran->id]);
    $pembayaran = PembayaranPpdb::factory()->create(['pendaftaran_id' => $pendaftaran->id]);
    
    // Soft delete pendaftaran
    $pendaftaran->delete();
    
    // Relationships should still exist in database (child models not soft deleted)
    expect(OrangTuaSiswa::find($orangTua->id))->not->toBeNull();
    expect(PembayaranPpdb::find($pembayaran->id))->not->toBeNull();
    
    // And should still be accessible through relationships (child models don't have SoftDeletes)
    $pendaftaran->refresh();
    expect($pendaftaran->orangTua->id)->toBe($orangTua->id);
    expect($pendaftaran->pembayaran->first()->id)->toBe($pembayaran->id);
    
    // Restore
    $pendaftaran->restore();
    
    // Should still be accessible
    $pendaftaran->refresh();
    expect($pendaftaran->orangTua->id)->toBe($orangTua->id);
    expect($pendaftaran->pembayaran->first()->id)->toBe($pembayaran->id);
})->group('us2', 'models');

test('PendaftaranSiswa forceDelete removes record and cascades to orang_tua_siswa', function () {
    $pendaftaran = PendaftaranSiswa::factory()->create();
    $orangTua = OrangTuaSiswa::factory()->create(['pendaftaran_id' => $pendaftaran->id]);
    
    $pendaftaran->forceDelete();
    
    // Both should be gone
    expect(PendaftaranSiswa::withTrashed()->find($pendaftaran->id))->toBeNull();
    expect(OrangTuaSiswa::find($orangTua->id))->toBeNull();
})->group('us2', 'models');