<?php

use Illuminate\Support\Facades\DB;

test('pendaftaran_siswa has composite unique index on nik_anak, tahun_ajaran_id, is_active', function () {
    $indexes = DB::select('SHOW INDEX FROM pendaftaran_siswa WHERE Key_name = "pendaftaran_siswa_nik_tahun_active_unique"');
    
    expect($indexes)->not->toBeEmpty();
    
    $columns = collect($indexes)->pluck('Column_name')->sort()->values()->all();
    expect($columns)->toEqual(['is_active', 'nik_anak', 'tahun_ajaran_id']);
})->group('us1', 'migrations');

test('pembayaran_ppdb has composite unique index on pendaftaran_id, kategori_pembayaran', function () {
    $indexes = DB::select('SHOW INDEX FROM pembayaran_ppdb WHERE Key_name = "pembayaran_ppdb_pendaftaran_kategori_unique"');
    
    expect($indexes)->not->toBeEmpty();
    
    $columns = collect($indexes)->pluck('Column_name')->sort()->values()->all();
    expect($columns)->toEqual(['kategori_pembayaran', 'pendaftaran_id']);
})->group('us1', 'migrations');