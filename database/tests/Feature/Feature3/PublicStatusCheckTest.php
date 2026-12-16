<?php

use App\Models\GelombangPpdb;
use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->group('bb05', 'bb08', 'bb13');

function seedPendaftaranForStatus(array $overrides = []): PendaftaranSiswa
{
    $year = TahunAjaran::factory()->create(['is_active' => true]);
    $wave = GelombangPpdb::factory()->create([
        'tahun_ajaran_id' => $year->id,
        'status_buka' => true,
        'tanggal_mulai' => now()->startOfYear()->format('Y-m-d'),
        'tanggal_selesai' => now()->addYears(2)->format('Y-m-d'),
    ]);

    $p = PendaftaranSiswa::factory()->create(array_merge([
        'tahun_ajaran_id' => $year->id,
        'gelombang_id' => $wave->id,
        'nik_anak' => '3201234567890123',
        'nama_lengkap' => 'Aisyah Putri',
        'alamat_lengkap' => 'Jl. Merdeka No. 15, RT 03/RW 05, Kel. Sukamaju, Kec. Cibinong',
        'status_pendaftaran' => 'menunggu_verifikasi',
    ], $overrides));

    // The controller matches on parent phone last-4, so attach a parent with a known number
    $p->orangTua()->create([
        'no_kk' => '3212345678901234',
        'nama_ayah' => 'Ahmad Fauzi',
        'nik_ayah' => '3201987654321098',
        'pekerjaan_ayah' => 'Wiraswasta',
        'penghasilan_ayah' => '2-3jt',
        'nama_ibu' => 'Siti Aminah',
        'nik_ibu' => '3201765432109876',
        'pekerjaan_ibu' => 'Ibu Rumah Tangga',
        'penghasilan_ibu' => '<1jt',
        'no_hp_wa' => '081234567890',
    ]);

    return $p;
}

test('cek-status with valid NIK and phone last 4 returns masked data', function () {
    seedPendaftaranForStatus();

    $response = $this->post('/cek-status', [
        'nik_anak' => '3201234567890123',
        'no_hp_wa_last4' => '7890',
    ]);

    $response->assertOk()->assertViewIs('public.cek-status');
    $html = $response->getContent();
    // Full NIK must never appear in output
    expect($html)->not->toContain('3201234567890123')
        ->and($html)->toContain('3201XXXXXX0123');
    // Full street address must not appear
    expect($html)->not->toContain('Jl. Merdeka No. 15');
});

test('cek-status with unknown combination shows uniform not-found message', function () {
    seedPendaftaranForStatus();

    $this->post('/cek-status', [
        'nik_anak' => '3201234567890123',
        'no_hp_wa_last4' => '0000',
    ])->assertSessionHas('error', 'Data tidak ditemukan');

    // Nobody with the parent's phone exists
    $this->post('/cek-status', [
        'nik_anak' => '9999999999999999',
        'no_hp_wa_last4' => '7890',
    ])->assertSessionHas('error', 'Data tidak ditemukan');
});

test('cek-status never reveals soft-deleted registration', function () {
    $p = seedPendaftaranForStatus();
    $p->delete();

    $this->post('/cek-status', [
        'nik_anak' => '3201234567890123',
        'no_hp_wa_last4' => '7890',
    ])->assertSessionHas('error', 'Data tidak ditemukan');
});

test('token route shows masked status for valid registration number', function () {
    $p = seedPendaftaranForStatus();

    $response = $this->get("/cek-status/token/{$p->no_pendaftaran}");

    $response->assertOk()->assertViewIs('public.token');
    $html = $response->getContent();
    expect($html)->not->toContain('3201234567890123')
        ->and($html)->not->toContain('Jl. Merdeka No. 15');
});

test('token route never reveals soft-deleted or unknown number', function () {
    $p = seedPendaftaranForStatus();
    $p->delete();

    $this->get("/cek-status/token/{$p->no_pendaftaran}")
        ->assertRedirect('/')
        ->assertSessionHas('error', 'Data tidak ditemukan');

    $this->get('/cek-status/token/PPDB-2099-99999')
        ->assertRedirect('/')
        ->assertSessionHas('error', 'Data tidak ditemukan');
});

test('cek-status requires NIK and phone digits', function () {
    $this->post('/cek-status', [])->assertSessionHasErrors(['nik_anak', 'no_hp_wa_last4']);
});