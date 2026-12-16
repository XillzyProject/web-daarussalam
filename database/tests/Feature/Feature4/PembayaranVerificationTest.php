<?php

use App\Models\GelombangPpdb;
use App\Models\OrangTuaSiswa;
use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Services\QuotaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->group('bb10');

beforeEach(function () {
    $this->year = TahunAjaran::factory()->create([
        'nama_tahun' => '2027/2028',
        'is_active' => true,
        'kuota_kelas_a' => 25,
        'kuota_kelas_b' => 55,
        'total_biaya' => 1300000,
    ]);
    $this->wave = GelombangPpdb::factory()->create(['tahun_ajaran_id' => $this->year->id, 'nomor_gelombang' => 1]);
    $this->admin = User::factory()->create(['peran' => 'admin']);
    $this->pendaftaran = PendaftaranSiswa::factory()->create([
        'tahun_ajaran_id' => $this->year->id,
        'gelombang_id' => $this->wave->id,
        'kelompok_belajar' => 'A',
        'status_pendaftaran' => 'menunggu_verifikasi',
    ]);
    OrangTuaSiswa::factory()->create(['pendaftaran_id' => $this->pendaftaran->id]);

    $this->bayar = fn (array $overrides = []) => array_merge([
        'kategori_pembayaran' => 'pembayaran_1',
        'nominal' => 100000,
        'metode_bayar' => 'tunai',
        'tanggal_bayar' => now()->format('Y-m-d'),
    ], $overrides);

    $this->catat = fn (array $data) => $this->actingAs($this->admin)
        ->post(route('admin.pendaftaran.pembayaran.store', $this->pendaftaran->no_pendaftaran), $data);
});

test('document status and its note are stored and visible on the detail page', function () {
    $this->actingAs($this->admin)
        ->patch(route('admin.pendaftaran.berkas', $this->pendaftaran->no_pendaftaran), [
            'status_berkas' => 'kurang_berkas',
            'catatan_kekurangan' => 'Fotokopi KK belum diserahkan',
        ])
        ->assertRedirect();

    expect($this->pendaftaran->fresh()->status_berkas)->toBe('kurang_berkas')
        ->and($this->pendaftaran->fresh()->catatan_kekurangan)->toBe('Fotokopi KK belum diserahkan');

    $this->actingAs($this->admin)
        ->get(route('admin.pendaftaran.show', $this->pendaftaran->no_pendaftaran))
        ->assertOk()
        ->assertSee('kurang_berkas')
        ->assertSee('Fotokopi KK belum diserahkan');
});

test('the first payment row stores category, stage, nominal, method, date and operator', function () {
    ($this->catat)(($this->bayar)())->assertRedirect();

    $row = $this->pendaftaran->pembayaran()->sole();

    expect($row->kategori_pembayaran)->toBe('pembayaran_1')
        ->and($row->tahap_ke)->toBe(1)
        ->and($row->nominal)->toBe(100000)
        ->and($row->metode_bayar)->toBe('tunai')
        ->and($row->user_id)->toBe($this->admin->id)
        ->and($this->pendaftaran->fresh()->status_pendaftaran)->toBe('menunggu_verifikasi');
});

test('the same payment category cannot be recorded twice', function () {
    ($this->catat)(($this->bayar)())->assertRedirect();

    ($this->catat)(($this->bayar)())->assertSessionHasErrors('kategori_pembayaran');

    expect($this->pendaftaran->pembayaran()->count())->toBe(1);
});

test('verifying the first payment marks the registration verified and takes exactly one seat', function () {
    ($this->catat)(($this->bayar)())->assertRedirect();

    $this->actingAs($this->admin)
        ->post(route('admin.pendaftaran.verifikasi', $this->pendaftaran->no_pendaftaran))
        ->assertRedirect();

    $quota = app(QuotaService::class);

    expect($this->pendaftaran->fresh()->status_pendaftaran)->toBe('terverifikasi')
        ->and($this->pendaftaran->fresh()->verified_by)->toBe($this->admin->id)
        ->and($this->pendaftaran->fresh()->verified_at)->not->toBeNull()
        ->and($quota->countActiveStudents($this->year->id, 'A'))->toBe(1)
        ->and($quota->remainingSeats($this->year->fresh(), 'A'))->toBe(24);
});

test('installments and settlement are recorded without touching status or seats', function () {
    ($this->catat)(($this->bayar)())->assertRedirect();
    $this->actingAs($this->admin)->post(route('admin.pendaftaran.verifikasi', $this->pendaftaran->no_pendaftaran))->assertRedirect();

    ($this->catat)(($this->bayar)(['kategori_pembayaran' => 'cicilan_2', 'nominal' => 500000]))->assertRedirect();
    ($this->catat)(($this->bayar)(['kategori_pembayaran' => 'pelunasan', 'nominal' => 700000]))->assertRedirect();

    $quota = app(QuotaService::class);

    expect($this->pendaftaran->pembayaran()->count())->toBe(3)
        ->and($this->pendaftaran->fresh()->status_pendaftaran)->toBe('terverifikasi')
        ->and($quota->countActiveStudents($this->year->id, 'A'))->toBe(1);
});

test('verification is rejected when the last seat is already taken', function () {
    $this->year->update(['kuota_kelas_a' => 1]);
    PendaftaranSiswa::factory()->create([
        'tahun_ajaran_id' => $this->year->id,
        'gelombang_id' => $this->wave->id,
        'kelompok_belajar' => 'A',
        'status_pendaftaran' => 'diterima',
    ]);

    ($this->catat)(($this->bayar)())->assertRedirect();

    $this->actingAs($this->admin)
        ->post(route('admin.pendaftaran.verifikasi', $this->pendaftaran->no_pendaftaran))
        ->assertSessionHasErrors('verifikasi');

    $quota = app(QuotaService::class);

    expect($this->pendaftaran->fresh()->status_pendaftaran)->toBe('menunggu_verifikasi')
        ->and($quota->countActiveStudents($this->year->id, 'A'))->toBe(1)
        ->and($quota->remainingSeats($this->year->fresh(), 'A'))->toBe(0);
});

test('verifying an already occupying registration never cuts a second seat', function () {
    ($this->catat)(($this->bayar)())->assertRedirect();
    $this->actingAs($this->admin)->post(route('admin.pendaftaran.verifikasi', $this->pendaftaran->no_pendaftaran));

    $this->pendaftaran->update(['status_pendaftaran' => 'diterima']);

    $this->actingAs($this->admin)
        ->post(route('admin.pendaftaran.verifikasi', $this->pendaftaran->no_pendaftaran))
        ->assertRedirect();

    $quota = app(QuotaService::class);

    expect($this->pendaftaran->fresh()->status_pendaftaran)->toBe('diterima')
        ->and($quota->countActiveStudents($this->year->id, 'A'))->toBe(1);
});

test('payment amounts must respect the remaining bill and the three stage limit', function () {
    ($this->catat)(($this->bayar)())->assertRedirect();

    ($this->catat)(($this->bayar)(['kategori_pembayaran' => 'cicilan_2', 'nominal' => 1200000]))
        ->assertSessionHasErrors('nominal');

    ($this->catat)(($this->bayar)(['kategori_pembayaran' => 'pelunasan', 'nominal' => 500000]))
        ->assertSessionHasErrors('nominal');

    ($this->catat)(($this->bayar)(['kategori_pembayaran' => 'cicilan_2', 'nominal' => 400000]))->assertRedirect();
    ($this->catat)(($this->bayar)(['kategori_pembayaran' => 'pelunasan', 'nominal' => 800000]))->assertRedirect();

    expect($this->pendaftaran->pembayaran()->count())->toBe(3)
        ->and((int) $this->pendaftaran->pembayaran()->sum('nominal'))->toBe(1300000);
});

test('rejecting a verified registrant stores the reason, releases the seat and keeps the payment history', function () {
    ($this->catat)(($this->bayar)())->assertRedirect();
    $this->actingAs($this->admin)->post(route('admin.pendaftaran.verifikasi', $this->pendaftaran->no_pendaftaran));
    $quota = app(QuotaService::class);
    expect($quota->countActiveStudents($this->year->id, 'A'))->toBe(1);

    $this->actingAs($this->admin)
        ->post(route('admin.pendaftaran.tolak', $this->pendaftaran->no_pendaftaran), [
            'alasan_penolakan' => 'Pendaftar mengundurkan diri',
        ])
        ->assertRedirect();

    $this->pendaftaran->refresh();

    expect($this->pendaftaran->status_pendaftaran)->toBe('ditolak')
        ->and($this->pendaftaran->alasan_penolakan)->toBe('Pendaftar mengundurkan diri')
        ->and($quota->countActiveStudents($this->year->id, 'A'))->toBe(0)
        ->and($this->pendaftaran->pembayaran()->count())->toBe(1);
});

test('rejecting without a reason is refused', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.pendaftaran.tolak', $this->pendaftaran->no_pendaftaran), ['alasan_penolakan' => ''])
        ->assertSessionHasErrors('alasan_penolakan');

    expect($this->pendaftaran->fresh()->status_pendaftaran)->toBe('menunggu_verifikasi');
});
