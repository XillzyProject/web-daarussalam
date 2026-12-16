<?php

use App\Models\GelombangPpdb;
use App\Models\OrangTuaSiswa;
use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Services\QuotaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->group('bb09');

beforeEach(function () {
    $this->year = TahunAjaran::factory()->create([
        'nama_tahun' => '2027/2028',
        'is_active' => true,
        'kuota_kelas_a' => 25,
        'kuota_kelas_b' => 55,
    ]);

    $this->wave = GelombangPpdb::factory()->create([
        'tahun_ajaran_id' => $this->year->id,
        'nomor_gelombang' => 1,
    ]);

    $this->admin = User::factory()->create(['peran' => 'admin']);
    $this->kepsek = User::factory()->create(['peran' => 'kepsek']);

    $this->payload = fn (array $overrides = []) => array_merge([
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
        'no_hp_wa' => '+62 812-3456-7890',
    ], $overrides);
});

test('list is searchable and filterable by status, class and jalur', function () {
    $match = PendaftaranSiswa::factory()->create([
        'tahun_ajaran_id' => $this->year->id,
        'gelombang_id' => $this->wave->id,
        'nama_lengkap' => 'Aisyah Rahma',
        'status_pendaftaran' => 'terverifikasi',
        'jalur_daftar' => 'offline',
    ]);
    PendaftaranSiswa::factory()->create([
        'tahun_ajaran_id' => $this->year->id,
        'gelombang_id' => $this->wave->id,
        'nama_lengkap' => 'Bilal Ahmad',
        'status_pendaftaran' => 'menunggu_verifikasi',
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.pendaftaran.index', ['q' => 'Aisyah', 'status' => 'terverifikasi', 'kelas' => 'A', 'jalur_daftar' => 'offline']))
        ->assertOk()
        ->assertSee('Aisyah Rahma')
        ->assertDontSee('Bilal Ahmad')
        ->assertSee($match->no_pendaftaran);

    $this->actingAs($this->kepsek)
        ->get(route('admin.pendaftaran.index'))
        ->assertOk()
        ->assertSee('Aisyah Rahma')
        ->assertSee('Bilal Ahmad');
});

test('detail page shows child, parent and payment history', function () {
    $pendaftaran = PendaftaranSiswa::factory()->create([
        'tahun_ajaran_id' => $this->year->id,
        'gelombang_id' => $this->wave->id,
    ]);
    OrangTuaSiswa::factory()->create([
        'pendaftaran_id' => $pendaftaran->id,
        'nama_ayah' => 'Budi Santoso',
        'nama_ibu' => 'Sari Dewi',
    ]);
    $pendaftaran->pembayaran()->create([
        'user_id' => $this->admin->id,
        'kategori_pembayaran' => 'pembayaran_1',
        'tahap_ke' => 1,
        'nominal' => 100000,
        'metode_bayar' => 'tunai',
        'tanggal_bayar' => now()->format('Y-m-d'),
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.pendaftaran.show', $pendaftaran->no_pendaftaran))
        ->assertOk()
        ->assertSee($pendaftaran->nama_lengkap)
        ->assertSee('Budi Santoso')
        ->assertSee('Sari Dewi')
        ->assertSee('pembayaran_1')
        ->assertSee('100.000');

    $this->actingAs($this->kepsek)
        ->get(route('admin.pendaftaran.show', $pendaftaran->no_pendaftaran))
        ->assertOk()
        ->assertSee('Budi Santoso');
});

test('admin stores a walk-in registration with normalized phone and offline path', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.pendaftaran.store'), ($this->payload)())
        ->assertRedirect();

    $pendaftaran = PendaftaranSiswa::firstWhere('nik_anak', '3273010101010001');

    expect($pendaftaran)->not->toBeNull()
        ->and($pendaftaran->jalur_daftar)->toBe('offline')
        ->and($pendaftaran->status_pendaftaran)->toBe('menunggu_verifikasi')
        ->and($pendaftaran->status_berkas)->toBe('belum_dicek')
        ->and($pendaftaran->no_pendaftaran)->toMatch('/^PPDB-2027-\d{5}$/')
        ->and($pendaftaran->orangTua->no_hp_wa)->toBe('081234567890');
});

test('active child NIK cannot register twice in the same academic year across waves', function () {
    $waveTwo = GelombangPpdb::factory()->create([
        'tahun_ajaran_id' => $this->year->id,
        'nomor_gelombang' => 2,
    ]);
    PendaftaranSiswa::factory()->create([
        'tahun_ajaran_id' => $this->year->id,
        'gelombang_id' => $waveTwo->id,
        'nik_anak' => '3273010101010001',
        'is_active' => 1,
    ]);

    $this->actingAs($this->admin)
        ->post(route('admin.pendaftaran.store'), ($this->payload)())
        ->assertSessionHasErrors('nik_anak');

    expect(PendaftaranSiswa::count())->toBe(1);
});

test('age under 48 months as of 1 July is rejected', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.pendaftaran.store'), ($this->payload)(['tanggal_lahir' => '2024-01-01']))
        ->assertSessionHasErrors('tanggal_lahir');

    expect(PendaftaranSiswa::count())->toBe(0);
});

test('moving an occupying registrant releases the old seat and takes the new one', function () {
    $pendaftaran = PendaftaranSiswa::factory()->create([
        'tahun_ajaran_id' => $this->year->id,
        'gelombang_id' => $this->wave->id,
        'kelompok_belajar' => 'A',
        'status_pendaftaran' => 'terverifikasi',
    ]);

    $this->actingAs($this->admin)
        ->put(route('admin.pendaftaran.update', $pendaftaran->no_pendaftaran), ($this->payload)([
            'kelompok_belajar' => 'B',
        ]))
        ->assertRedirect(route('admin.pendaftaran.show', $pendaftaran->no_pendaftaran));

    $quota = app(QuotaService::class);
    $pendaftaran->refresh();

    expect($pendaftaran->kelompok_belajar)->toBe('B')
        ->and($quota->countActiveStudents($this->year->id, 'A'))->toBe(0)
        ->and($quota->countActiveStudents($this->year->id, 'B'))->toBe(1)
        ->and($this->year->fresh()->kelas_a_buka)->toBeTrue()
        ->and($this->year->fresh()->kelas_b_buka)->toBeTrue();
});

test('moving an occupying registrant into a full class is rejected without changes', function () {
    $this->year->update(['kuota_kelas_b' => 1]);
    PendaftaranSiswa::factory()->create([
        'tahun_ajaran_id' => $this->year->id,
        'gelombang_id' => $this->wave->id,
        'kelompok_belajar' => 'B',
        'status_pendaftaran' => 'diterima',
    ]);
    $pendaftaran = PendaftaranSiswa::factory()->create([
        'tahun_ajaran_id' => $this->year->id,
        'gelombang_id' => $this->wave->id,
        'kelompok_belajar' => 'A',
        'status_pendaftaran' => 'terverifikasi',
    ]);
    $this->actingAs($this->admin)
        ->put(route('admin.pendaftaran.update', $pendaftaran->no_pendaftaran), ($this->payload)([
            'kelompok_belajar' => 'B',
        ]))
        ->assertSessionHasErrors('kelompok_belajar');

    $quota = app(QuotaService::class);
    $pendaftaran->refresh();

    expect($pendaftaran->kelompok_belajar)->toBe('A')
        ->and($pendaftaran->nama_lengkap)->not->toBe('Aisyah Rahma')
        ->and($quota->countActiveStudents($this->year->id, 'A'))->toBe(1)
        ->and($quota->countActiveStudents($this->year->id, 'B'))->toBe(1);
});
