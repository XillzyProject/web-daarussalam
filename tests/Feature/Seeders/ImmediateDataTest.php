<?php

use App\Models\ProfilSekolah;
use App\Models\Guru;
use App\Models\KurikulumMateri;
use App\Models\TahunAjaran;
use App\Models\GelombangPpdb;

test('ProfilSekolah seeder creates correct data', function () {
    $this->artisan('db:seed', ['--class' => 'ProfilSekolahSeeder']);
    
    $profil = ProfilSekolah::first();
    expect($profil)->not->toBeNull();
    expect($profil->nama_sekolah)->toBe('RA Daarussalam');
    expect($profil->nsm)->toBe('101232010146');
    expect($profil->npsn)->toBe('69733124');
    expect($profil->akreditasi)->toBe('B');
    expect($profil->alamat)->toContain('Bojonggede');
})->group('us3', 'seeders');

test('Guru seeder creates 3 core staff', function () {
    $this->artisan('db:seed', ['--class' => 'GuruSeeder']);
    
    $guru = Guru::all();
    expect($guru)->toHaveCount(3);
    
    $names = $guru->pluck('nama_lengkap')->toArray();
    expect($names)->toContain('H. Jundan Jamal');
    expect($names)->toContain('Ibu Nurasiah');
    expect($names)->toContain('Ning Hajriawati');
})->group('us3', 'seeders');

test('KurikulumMateri seeder creates 4 ekstrakurikuler', function () {
    $this->artisan('db:seed', ['--class' => 'KurikulumMateriSeeder']);
    
    $ekstrakurikuler = KurikulumMateri::where('kategori', 'ekstrakurikuler')
        ->where('is_active', true)
        ->get();
    
    expect($ekstrakurikuler)->toHaveCount(4);
    
    $titles = $ekstrakurikuler->pluck('judul')->toArray();
    expect($titles)->toContain('Drumband');
    expect($titles)->toContain('Mewarnai');
    expect($titles)->toContain('Tahfidz');
    expect($titles)->toContain('Menari');
})->group('us3', 'seeders');

test('TahunAjaran seeder creates 2027/2028 active', function () {
    $this->artisan('db:seed', ['--class' => 'TahunAjaranSeeder']);
    
    $tahunAjaran = TahunAjaran::first();
    expect($tahunAjaran)->not->toBeNull();
    expect($tahunAjaran->nama_tahun)->toBe('2027/2028');
    expect($tahunAjaran->kuota_kelas_a)->toBe(25);
    expect($tahunAjaran->kuota_kelas_b)->toBe(55);
    expect($tahunAjaran->total_biaya)->toBe(1300000);
    expect($tahunAjaran->is_active)->toBeTrue();
})->group('us3', 'seeders');

test('GelombangPpdb seeder creates 3 waves', function () {
    $this->artisan('db:seed', ['--class' => 'TahunAjaranSeeder']);
    $this->artisan('db:seed', ['--class' => 'GelombangPpdbSeeder']);
    
    $gelombang = GelombangPpdb::all();
    expect($gelombang)->toHaveCount(3);
    
    $numbers = $gelombang->pluck('nomor_gelombang')->sort()->toArray();
    expect($numbers)->toBe([1, 2, 3]);
    
    // Check all have status_buka = false initially
    expect($gelombang->every(fn($g) => $g->status_buka === false))->toBeTrue();
})->group('us3', 'seeders');

test('Full seed creates all immediate data', function () {
    $this->artisan('migrate:fresh --seed');
    
    expect(ProfilSekolah::count())->toBe(1);
    expect(Guru::count())->toBe(3);
    expect(KurikulumMateri::where('kategori', 'ekstrakurikuler')->where('is_active', true)->count())->toBe(4);
    expect(TahunAjaran::count())->toBe(1);
    expect(GelombangPpdb::count())->toBe(3);
})->group('us3', 'seeders');