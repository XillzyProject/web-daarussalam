<?php

use App\Models\GelombangPpdb;
use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->group('bb05');

function openWave(TahunAjaran $year): GelombangPpdb
{
    return GelombangPpdb::factory()->create([
        'tahun_ajaran_id' => $year->id,
        'status_buka' => true,
        'tanggal_mulai' => now()->startOfYear()->format('Y-m-d'),
        'tanggal_selesai' => now()->addYears(2)->format('Y-m-d'),
    ]);
}

test('daftar form opens when an active year with an open wave has seats', function () {
    $year = TahunAjaran::factory()->create(['is_active' => true]);
    openWave($year);

    $this->get('/daftar')->assertOk()->assertViewIs('public.daftar');
});

test('daftar redirects when there is no active year', function () {
    TahunAjaran::factory()->create(['is_active' => false]);

    $this->get('/daftar')
        ->assertRedirect('/')
        ->assertSessionHas('error', 'Tidak ada tahun ajaran aktif');
});

test('daftar redirects when no wave is open', function () {
    $year = TahunAjaran::factory()->create(['is_active' => true]);
    GelombangPpdb::factory()->create(['tahun_ajaran_id' => $year->id, 'status_buka' => false]);

    $this->get('/daftar')
        ->assertRedirect('/')
        ->assertSessionHas('error', 'Belum ada gelombang pendaftaran yang dibuka');
});

test('daftar redirects when every class is closed on the active year', function () {
    $year = TahunAjaran::factory()->create(['is_active' => true, 'kuota_kelas_a' => 1, 'kuota_kelas_b' => 1]);
    openWave($year);
    foreach (['A', 'B'] as $class) {
        PendaftaranSiswa::factory()->create([
            'tahun_ajaran_id' => $year->id,
            'gelombang_id' => $year->gelombang()->first()->id,
            'kelompok_belajar' => $class,
            'status_pendaftaran' => 'diterima',
        ]);
    }

    $this->get('/daftar')
        ->assertRedirect('/')
        ->assertSessionHas('error', 'Kuota Kelas A dan Kelas B telah penuh');
});