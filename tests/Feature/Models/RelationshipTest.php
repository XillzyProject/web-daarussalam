<?php

use App\Models\PendaftaranSiswa;
use App\Models\OrangTuaSiswa;
use App\Models\PembayaranPpdb;
use App\Models\TahunAjaran;
use App\Models\GelombangPpdb;
use App\Models\User;
use App\Models\BeritaAgenda;

test('PendaftaranSiswa relationships return correct types', function () {
    $pendaftaran = PendaftaranSiswa::factory()->create();
    
    // belongsTo relationships
    expect($pendaftaran->tahunAjaran())->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class);
    expect($pendaftaran->gelombang())->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class);
    expect($pendaftaran->verifiedBy())->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class);
    expect($pendaftaran->approvedBy())->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class);
    
    // hasOne relationship
    expect($pendaftaran->orangTua())->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\HasOne::class);
    
    // hasMany relationship
    expect($pendaftaran->pembayaran())->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class);
})->group('us2', 'models');

test('TahunAjaran relationships return correct types', function () {
    $tahunAjaran = TahunAjaran::factory()->create();
    
    expect($tahunAjaran->gelombang())->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class);
    expect($tahunAjaran->pendaftaran())->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class);
})->group('us2', 'models');

test('GelombangPpdb relationships return correct types', function () {
    $gelombang = GelombangPpdb::factory()->create();
    
    expect($gelombang->tahunAjaran())->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class);
    expect($gelombang->pendaftaran())->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class);
})->group('us2', 'models');

test('OrangTuaSiswa relationship returns correct type', function () {
    $orangTua = OrangTuaSiswa::factory()->create();
    
    expect($orangTua->pendaftaran())->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class);
})->group('us2', 'models');

test('PembayaranPpdb relationships return correct types', function () {
    $pembayaran = PembayaranPpdb::factory()->create();
    
    expect($pembayaran->pendaftaran())->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class);
    expect($pembayaran->user())->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class);
})->group('us2', 'models');

test('BeritaAgenda relationship returns correct type', function () {
    $berita = BeritaAgenda::factory()->create();
    
    expect($berita->user())->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class);
})->group('us2', 'models');

test('User relationships return correct types', function () {
    $user = User::factory()->create();
    
    expect($user->beritaAgenda())->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class);
    expect($user->pembayaran())->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class);
    expect($user->verifiedPendaftaran())->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class);
    expect($user->approvedPendaftaran())->toBeInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class);
})->group('us2', 'models');