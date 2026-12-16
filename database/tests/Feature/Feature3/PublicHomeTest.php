<?php

use App\Models\GelombangPpdb;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->group('bb05');

test('home page shows school data and active registration status', function () {
    $year = TahunAjaran::factory()->create([
        'nama_tahun' => '2027/2028',
        'kuota_kelas_a' => 25,
        'kuota_kelas_b' => 55,
        'is_active' => true,
    ]);
    GelombangPpdb::factory()->create([
        'tahun_ajaran_id' => $year->id,
        'status_buka' => true,
        'tanggal_mulai' => now()->startOfYear()->format('Y-m-d'),
        'tanggal_selesai' => now()->addMonth()->format('Y-m-d'),
    ]);

    $response = $this->get('/');

    $response->assertOk()
        ->assertViewIs('public.home')
        ->assertViewHasAll([
            'profil_sekolah',
            'kurikulum_materi',
            'fasilitas',
            'guru',
            'berita_agenda',
            'prestasi_siswa',
            'tahun_ajaran',
            'gelombang',
            'remaining_seats',
        ]);
    expect($response->viewData('tahun_ajaran')->id)->toBe($year->id)
        ->and($response->viewData('gelombang')->id)->not->toBeNull()
        ->and($response->viewData('remaining_seats')['A'])->toBe(25)
        ->and($response->viewData('remaining_seats')['B'])->toBe(55);
});

test('home page renders when no active year exists', function () {
    TahunAjaran::factory()->create(['is_active' => false]);

    $this->get('/')->assertOk()->assertViewIs('public.home');
});