<?php

use App\Models\GelombangPpdb;
use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->group('bb05', 'bb06', 'bb07');

function openWaveFor(TahunAjaran $year): GelombangPpdb
{
    return GelombangPpdb::factory()->create([
        'tahun_ajaran_id' => $year->id,
        'status_buka' => true,
        'tanggal_mulai' => now()->startOfYear()->format('Y-m-d'),
        'tanggal_selesai' => now()->addYears(2)->format('Y-m-d'),
    ]);
}

function validPayload(array $overrides = []): array
{
    static $nikCounter = 0;
    $nikAnak = '32' . str_pad((string) (++$nikCounter * 123456789), 14, '0', STR_PAD_LEFT);

    return array_merge([
        'kelompok_belajar' => 'A',
        'nama_lengkap' => 'Aisyah Putri',
        'nama_panggilan' => 'Aisyah',
        'nik_anak' => $nikAnak,
        'no_akta_lahir' => 'AKTA-0001',
        'tempat_lahir' => 'Bandung',
        'tanggal_lahir' => now()->subYears(7)->format('Y-m-d'),
        'jenis_kelamin' => 'P',
        'anak_ke' => 1,
        'jumlah_saudara' => 2,
        'alamat_lengkap' => 'Jl. Merdeka No. 1, Kel. Sukamaju, Kec. Cimahi, Bandung',
        'ukuran_seragam' => 'M',
        'persetujuan_data' => 1,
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
    ], $overrides);
}

test('valid registration creates pendaftaran and orang tua, returns registration number', function () {
    $year = TahunAjaran::factory()->create(['is_active' => true]);
    openWaveFor($year);

    $response = $this->post('/daftar', validPayload());

    $response->assertRedirect('/');
    // Registration number is embedded in the success message
    $this->assertStringContainsString('Pendaftaran berhasil', session('success'));

    $pendaftaran = PendaftaranSiswa::first();
    expect($pendaftaran)->not->toBeNull()
        ->and($pendaftaran->no_pendaftaran)->toMatch('/^PPDB-\d{4}-\d{5}$/')
        ->and($pendaftaran->tahun_ajaran_id)->toBe($year->id)
        ->and($pendaftaran->gelombang_id)->toBe($year->gelombang()->first()->id)
        ->and($pendaftaran->getRawOriginal('is_active'))->toBe(1)
        ->and($pendaftaran->status_pendaftaran)->toBe('menunggu_verifikasi')
        ->and($pendaftaran->status_berkas)->toBe('belum_dicek')
        ->and($pendaftaran->jumlah_saudara)->toBe(2);

    $ortu = $pendaftaran->orangTua;
    expect($ortu)->not->toBeNull()
        ->and($ortu->no_hp_wa)->toBe('081234567890')
        ->and($ortu->nik_ayah)->toBe('3201987654321098');
});

test('phone normalization converts +62, 62, spaces and dashes to 08 format', function () {
    $year = TahunAjaran::factory()->create(['is_active' => true]);
    openWaveFor($year);

    foreach (['+6281234567890', '6281234567890', '0812 3456 7890', "'0812-3456-7890"] as $raw) {
        $this->post('/daftar', validPayload(['no_hp_wa' => $raw]));
    }

    expect(PendaftaranSiswa::count())->toBe(4);
    foreach (PendaftaranSiswa::all() as $p) {
        expect($p->orangTua->no_hp_wa)->toBe('081234567890');
    }
});

test('persetujuan_data is required and must be accepted', function () {
    $year = TahunAjaran::factory()->create(['is_active' => true]);
    openWaveFor($year);

    $this->post('/daftar', validPayload(['persetujuan_data' => null]))
        ->assertSessionHasErrors('persetujuan_data');
    $this->post('/daftar', validPayload(['persetujuan_data' => 0]))
        ->assertSessionHasErrors('persetujuan_data');
    expect(PendaftaranSiswa::count())->toBe(0);
});

test('rejects child younger than 48 months on July 1 of the school year', function () {
    $year = TahunAjaran::factory()->create(['is_active' => true, 'nama_tahun' => '2027/2028']);
    openWaveFor($year);
    // Reference date = 2027-07-01 minus 48 months = 2023-07-01. Born a day after -> too young.
    $this->post('/daftar', validPayload(['tanggal_lahir' => '2023-07-02']))
        ->assertSessionHasErrors('tanggal_lahir');
    expect(PendaftaranSiswa::count())->toBe(0);
});

test('accepts child exactly 48 months old and a 7 year old', function () {
    $year = TahunAjaran::factory()->create(['is_active' => true, 'nama_tahun' => '2027/2028']);
    openWaveFor($year);

    // 2023-07-01 is exactly the reference date (before_or_equal allows it)
    $this->post('/daftar', validPayload(['tanggal_lahir' => '2023-07-01']))
        ->assertSessionDoesntHaveErrors('tanggal_lahir');
    // Second: own NIK to avoid unique-error interference
    $this->post('/daftar', validPayload(['tanggal_lahir' => '2020-05-15', 'nik_anak' => '3201234567890199']))
        ->assertSessionDoesntHaveErrors('tanggal_lahir');
    expect(PendaftaranSiswa::count())->toBe(2);
});

test('rejects duplicate NIK on same active year but allows re-registration after soft delete', function () {
    $year = TahunAjaran::factory()->create(['is_active' => true, 'nama_tahun' => '2027/2028']);
    openWaveFor($year);

    $nik = '32' . str_pad((string) 9909000111, 14, '0', STR_PAD_LEFT); // duplicate NIK reused below

    // First registration succeeds
    $this->post('/daftar', validPayload(['nik_anak' => $nik]))->assertRedirect('/');
    expect(PendaftaranSiswa::count())->toBe(1);

    // Same NIK again fails with unique error
    $this->post('/daftar', validPayload(['nik_anak' => $nik]))
        ->assertSessionHasErrors('nik_anak');
    expect(PendaftaranSiswa::count())->toBe(1);

    // Soft delete the first, then re-register same NIK succeeds
    PendaftaranSiswa::first()->delete();
    $this->post('/daftar', validPayload(['nik_anak' => $nik]))->assertRedirect('/');
    expect(PendaftaranSiswa::withTrashed()->count())->toBe(2)
        ->and(PendaftaranSiswa::count())->toBe(1);
});

test('jumlah_saudara accepts 0', function () {
    $year = TahunAjaran::factory()->create(['is_active' => true]);
    openWaveFor($year);

    $this->post('/daftar', validPayload(['jumlah_saudara' => 0]))->assertRedirect('/');
    expect(PendaftaranSiswa::first()->jumlah_saudara)->toBe(0);
});

test('rejects registration when selected class is closed', function () {
    $year = TahunAjaran::factory()->create([
        'is_active' => true, 'kelas_a_buka' => false, 'kuota_kelas_a' => 1,
    ]);
    openWaveFor($year);
    // Fill class A so quota service closes it
    PendaftaranSiswa::factory()->create([
        'tahun_ajaran_id' => $year->id,
        'gelombang_id' => $year->gelombang()->first()->id,
        'kelompok_belajar' => 'A',
        'status_pendaftaran' => 'diterima',
    ]);

    $this->post('/daftar', validPayload(['kelompok_belajar' => 'A']))
        ->assertSessionHasErrors('kelompok_belajar');
    expect(PendaftaranSiswa::count())->toBe(1);
});

test('rejects registration when no wave is open', function () {
    $year = TahunAjaran::factory()->create(['is_active' => true]);
    GelombangPpdb::factory()->create(['tahun_ajaran_id' => $year->id, 'status_buka' => false]);

    $this->post('/daftar', validPayload())
        ->assertSessionHasErrors('base');
    expect(PendaftaranSiswa::count())->toBe(0);
});

test('closed Kelas A with Kelas B open rejects Kelas A only', function () {
    $year = TahunAjaran::factory()->create([
        'is_active' => true, 'kelas_a_buka' => false, 'kelas_b_buka' => true,
    ]);
    openWaveFor($year);

    $this->post('/daftar', validPayload(['kelompok_belajar' => 'A']))
        ->assertSessionHasErrors('kelompok_belajar', 'Kelas A sudah penuh');
    expect(PendaftaranSiswa::count())->toBe(0);

    $this->post('/daftar', validPayload(['kelompok_belajar' => 'B']))->assertRedirect('/');
    expect(PendaftaranSiswa::count())->toBe(1)
        ->and(PendaftaranSiswa::first()->kelompok_belajar)->toBe('B');
});

test('rate limit window resets after 61 seconds', function () {
    \Illuminate\Support\Facades\RateLimiter::clear('public:127.0.0.1');
    $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1']);

    $year = TahunAjaran::factory()->create(['is_active' => true]);
    openWaveFor($year);

    // 30 allowed requests to the two throttled routes, then the 31st is 429
    for ($i = 0; $i < 30; $i++) {
        $this->post('/cek-status', ['nik_anak' => '3201234567890123', 'no_hp_wa_last4' => '7890'])
            ->assertStatus(302);
    }
    $this->post('/cek-status', ['nik_anak' => '3201234567890123', 'no_hp_wa_last4' => '7890'])
        ->assertStatus(429)
        ->assertSee('Terlalu banyak permintaan. Silakan coba lagi nanti.');

    // Jump past the window: the limit resets and the request succeeds (still 404 data-not-found)
    \Carbon\Carbon::setTestNow(now()->addSeconds(61));
    $this->post('/cek-status', ['nik_anak' => '3201234567890123', 'no_hp_wa_last4' => '7890'])
        ->assertStatus(302);
});

test('registration rolls back completely when creating orang tua fails', function () {
    $year = TahunAjaran::factory()->create(['is_active' => true]);
    openWaveFor($year);

    // Force orang_tua_siswa insert to fail inside the transaction.
    \App\Models\OrangTuaSiswa::creating(function () {
        throw new \RuntimeException('Simulated failure during transaction');
    });

    $this->post('/daftar', validPayload())
        ->assertSessionHas('error', 'Terjadi kesalahan saat menyimpan pendaftaran. Silakan coba lagi.');

    expect(PendaftaranSiswa::count())->toBe(0)
        ->and(\App\Models\OrangTuaSiswa::count())->toBe(0);

    \App\Models\OrangTuaSiswa::flushEventListeners();
});
