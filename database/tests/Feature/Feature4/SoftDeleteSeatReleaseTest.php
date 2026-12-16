<?php

use App\Models\GelombangPpdb;
use App\Models\OrangTuaSiswa;
use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Services\QuotaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->group('bb11');

beforeEach(function () {
    $this->year = TahunAjaran::factory()->create([
        'nama_tahun' => '2027/2028',
        'is_active' => true,
        'kuota_kelas_a' => 1,
        'kuota_kelas_b' => 55,
    ]);
    $this->wave = GelombangPpdb::factory()->create(['tahun_ajaran_id' => $this->year->id, 'nomor_gelombang' => 1]);
    $this->admin = User::factory()->create(['peran' => 'admin']);
    $this->pendaftaran = PendaftaranSiswa::factory()->create([
        'tahun_ajaran_id' => $this->year->id,
        'gelombang_id' => $this->wave->id,
        'kelompok_belajar' => 'A',
        'nik_anak' => '3273010101010001',
        'status_pendaftaran' => 'terverifikasi',
    ]);
    OrangTuaSiswa::factory()->create(['pendaftaran_id' => $this->pendaftaran->id]);
});

test('soft deleting fills deleted_at, nulls is_active and removes the row from the list', function () {
    $this->actingAs($this->admin)
        ->delete(route('admin.pendaftaran.destroy', $this->pendaftaran->no_pendaftaran))
        ->assertRedirect(route('admin.pendaftaran.index'));

    $row = PendaftaranSiswa::withTrashed()->findOrFail($this->pendaftaran->id);

    expect($row->deleted_at)->not->toBeNull()
        ->and($row->is_active)->toBeNull()
        ->and(PendaftaranSiswa::count())->toBe(0);

    $this->actingAs($this->admin)
        ->get(route('admin.pendaftaran.index'))
        ->assertOk()
        ->assertDontSee($this->pendaftaran->no_pendaftaran);

    $this->actingAs($this->admin)
        ->get(route('admin.pendaftaran.show', $this->pendaftaran->no_pendaftaran))
        ->assertNotFound();
});

test('soft deleting an occupying registrant releases exactly one seat', function () {
    $quota = app(QuotaService::class);
    expect($quota->countActiveStudents($this->year->id, 'A'))->toBe(1)
        ->and($quota->remainingSeats($this->year->fresh(), 'A'))->toBe(0);

    $this->actingAs($this->admin)->delete(route('admin.pendaftaran.destroy', $this->pendaftaran->no_pendaftaran));

    expect($quota->countActiveStudents($this->year->id, 'A'))->toBe(0)
        ->and($quota->remainingSeats($this->year->fresh(), 'A'))->toBe(1)
        ->and($this->year->fresh()->kelas_a_buka)->toBeTrue();
});

test('the same child NIK can register again after the old row is soft deleted', function () {
    $this->actingAs($this->admin)->delete(route('admin.pendaftaran.destroy', $this->pendaftaran->no_pendaftaran));

    $this->actingAs($this->admin)
        ->post(route('admin.pendaftaran.store'), [
            'tahun_ajaran_id' => $this->year->id,
            'gelombang_id' => $this->wave->id,
            'kelompok_belajar' => 'A',
            'ukuran_seragam' => 'M',
            'nama_lengkap' => 'Aisyah Rahma',
            'nama_panggilan' => 'Aisyah',
            'nik_anak' => '3273010101010001',
            'no_akta_lahir' => 'AKTA-00123',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2020-05-05',
            'jenis_kelamin' => 'P',
            'anak_ke' => 1,
            'jumlah_saudara' => 1,
            'alamat_lengkap' => 'Jl. Contoh No. 1',
            'no_kk' => '3273010101019999',
            'nama_ayah' => 'Budi',
            'nik_ayah' => '3273010101018888',
            'pekerjaan_ayah' => 'Karyawan',
            'penghasilan_ayah' => '3-5jt',
            'nama_ibu' => 'Sari',
            'nik_ibu' => '3273010101017777',
            'pekerjaan_ibu' => 'Guru',
            'penghasilan_ibu' => '1-2jt',
            'no_hp_wa' => '081234567890',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    expect(PendaftaranSiswa::count())->toBe(1)
        ->and(PendaftaranSiswa::withTrashed()->where('nik_anak', '3273010101010001')->count())->toBe(2);
});

test('deleting the same registrant twice answers not found and never inflates the quota', function () {
    $this->actingAs($this->admin)->delete(route('admin.pendaftaran.destroy', $this->pendaftaran->no_pendaftaran));

    $this->actingAs($this->admin)
        ->delete(route('admin.pendaftaran.destroy', $this->pendaftaran->no_pendaftaran))
        ->assertNotFound();

    $quota = app(QuotaService::class);

    expect($quota->countActiveStudents($this->year->id, 'A'))->toBe(0)
        ->and($quota->remainingSeats($this->year->fresh(), 'A'))->toBe(1);
});

test('soft deleting an unpaid registrant keeps them out of every list without touching seats', function () {
    $unpaid = PendaftaranSiswa::factory()->create([
        'tahun_ajaran_id' => $this->year->id,
        'gelombang_id' => $this->wave->id,
        'kelompok_belajar' => 'B',
        'status_pendaftaran' => 'menunggu_verifikasi',
    ]);

    $this->actingAs($this->admin)
        ->delete(route('admin.pendaftaran.destroy', $unpaid->no_pendaftaran))
        ->assertRedirect();

    $row = PendaftaranSiswa::withTrashed()->findOrFail($unpaid->id);
    $quota = app(QuotaService::class);

    expect($row->deleted_at)->not->toBeNull()
        ->and($row->is_active)->toBeNull()
        ->and($quota->countActiveStudents($this->year->id, 'B'))->toBe(0)
        ->and($quota->countActiveStudents($this->year->id, 'A'))->toBe(1);
});
