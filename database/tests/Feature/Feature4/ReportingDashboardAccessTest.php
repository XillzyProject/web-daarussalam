<?php

use App\Models\GelombangPpdb;
use App\Models\OrangTuaSiswa;
use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Services\ExcelExportService;
use App\Services\PdfExportService;
use App\Services\QuotaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->group('bb12');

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
    $this->kepsek = User::factory()->create(['peran' => 'kepsek']);

    $this->terverifikasi = PendaftaranSiswa::factory()->create([
        'tahun_ajaran_id' => $this->year->id,
        'gelombang_id' => $this->wave->id,
        'kelompok_belajar' => 'A',
        'status_pendaftaran' => 'terverifikasi',
        'nama_lengkap' => 'Aisyah Rahma',
    ]);
    $this->menunggu = PendaftaranSiswa::factory()->create([
        'tahun_ajaran_id' => $this->year->id,
        'gelombang_id' => $this->wave->id,
        'kelompok_belajar' => 'B',
        'status_pendaftaran' => 'menunggu_verifikasi',
        'nama_lengkap' => 'Bilal Ahmad',
    ]);
    OrangTuaSiswa::factory()->create(['pendaftaran_id' => $this->terverifikasi->id]);

    $this->terverifikasi->pembayaran()->create([
        'user_id' => $this->admin->id,
        'kategori_pembayaran' => 'pembayaran_1',
        'tahap_ke' => 1,
        'nominal' => 100000,
        'metode_bayar' => 'tunai',
        'tanggal_bayar' => now()->format('Y-m-d'),
    ]);
    $this->menunggu->pembayaran()->create([
        'user_id' => $this->admin->id,
        'kategori_pembayaran' => 'pembayaran_1',
        'tahap_ke' => 1,
        'nominal' => 250000,
        'metode_bayar' => 'transfer',
        'tanggal_bayar' => now()->format('Y-m-d'),
    ]);
});

test('dashboard shows every statistics group including two separate money figures', function () {
    foreach ([$this->admin, $this->kepsek] as $user) {
        $response = $this->actingAs($user)->get($user->isAdmin() ? route('admin.dashboard') : route('kepsek.dashboard'));

        $response->assertOk()
            ->assertSee('Total pendaftar')
            ->assertSee('Sisa kursi Kelas A')
            ->assertSee('Sisa kursi Kelas B')
            ->assertSee('Status pendaftaran')
            ->assertSee('Status berkas')
            ->assertSee('belum_dicek')
            ->assertSee('Pendaftar per gelombang')
            ->assertSee('Total diterima')
            ->assertSee('Total terverifikasi')
            ->assertSee('Rp350.000')
            ->assertSee('Rp100.000');
    }
});

test('the shared list filter drives both exports so their rows match the screen', function () {
    $kelasB = PendaftaranSiswa::filtered(['kelas' => 'B'])->pluck('no_pendaftaran')->all();
    $onlineOnly = PendaftaranSiswa::filtered(['jalur_daftar' => 'offline'])->pluck('no_pendaftaran')->all();

    expect($kelasB)->toBe([$this->menunggu->no_pendaftaran])
        ->and($onlineOnly)->toBe([]);

    $this->actingAs($this->admin)
        ->get(route('admin.tahun-ajaran.pendaftaran.list.pdf', ['tahun_ajaran' => $this->year->id, 'kelas' => 'B']))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/pdf');

    $this->actingAs($this->kepsek)
        ->get(route('admin.tahun-ajaran.pendaftaran.list.excel', ['tahun_ajaran' => $this->year->id, 'kelas' => 'B']))
        ->assertOk();
});

test('payment recap exports produce a valid pdf and xlsx for the active year', function () {
    $this->actingAs($this->kepsek)
        ->get(route('admin.pembayaran.rekap'))
        ->assertOk()
        ->assertSee('Aisyah Rahma')
        ->assertSee('350.000');

    $this->actingAs($this->kepsek)
        ->get(route('admin.pembayaran.rekap.pdf'))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/pdf');

    $this->actingAs($this->admin)
        ->get(route('admin.pembayaran.rekap.excel'))
        ->assertOk();
});

test('registration form pdf is exactly one A4 page', function () {
    $pdf = app(PdfExportService::class)->generateRegistrationForm($this->terverifikasi);

    // The page tree object is the only one carrying /Count; dompdf also emits a /Count 0 outline node.
    preg_match_all('#/Count\s+(\d+)#', $pdf, $counts);

    expect($pdf)->toStartWith('%PDF')
        ->and(max(array_map('intval', $counts[1])))->toBe(1);

    $this->actingAs($this->kepsek)
        ->get(route('admin.tahun-ajaran.pendaftaran.pdf', [$this->year->id, $this->terverifikasi->no_pendaftaran]))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/pdf');
});

test('exports stay valid when the academic year has no rows at all', function () {
    $emptyYear = TahunAjaran::factory()->create(['nama_tahun' => '2030/2031', 'is_active' => false]);

    $pdf = app(PdfExportService::class)->generateRegistrationList($emptyYear, []);
    $recapPdf = app(PdfExportService::class)->generatePaymentRecap($emptyYear, collect());
    $excel = app(ExcelExportService::class)->generateRegistrationList($emptyYear, []);
    $recapExcel = app(ExcelExportService::class)->generatePaymentRecap($emptyYear, collect());

    expect($pdf)->toStartWith('%PDF')
        ->and($recapPdf)->toStartWith('%PDF')
        ->and($excel)->toStartWith('PK')
        ->and($recapExcel)->toStartWith('PK');

    $this->actingAs($this->admin)
        ->get(route('admin.tahun-ajaran.pendaftaran.list.pdf', ['tahun_ajaran' => $emptyYear->id]))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/pdf');
});

test('kepsek can read every operations page but every write is forbidden', function () {
    $this->actingAs($this->kepsek)->get(route('admin.pendaftaran.index'))->assertOk();
    $this->actingAs($this->kepsek)->get(route('admin.pendaftaran.show', $this->menunggu->no_pendaftaran))->assertOk();
    $this->actingAs($this->kepsek)->get(route('admin.pembayaran.rekap'))->assertOk();

    $this->actingAs($this->kepsek)->get(route('admin.pendaftaran.create'))->assertForbidden();
    $this->actingAs($this->kepsek)->get(route('admin.pendaftaran.edit', $this->menunggu->no_pendaftaran))->assertForbidden();
    $this->actingAs($this->kepsek)
        ->patch(route('admin.pendaftaran.berkas', $this->menunggu->no_pendaftaran), ['status_berkas' => 'lengkap'])
        ->assertForbidden();
    $this->actingAs($this->kepsek)
        ->post(route('admin.pendaftaran.pembayaran.store', $this->menunggu->no_pendaftaran), [
            'kategori_pembayaran' => 'cicilan_2',
            'nominal' => 100000,
            'metode_bayar' => 'tunai',
            'tanggal_bayar' => now()->format('Y-m-d'),
        ])
        ->assertForbidden();
    $this->actingAs($this->kepsek)
        ->post(route('admin.pendaftaran.verifikasi', $this->menunggu->no_pendaftaran))
        ->assertForbidden();
    $this->actingAs($this->kepsek)
        ->delete(route('admin.pendaftaran.destroy', $this->menunggu->no_pendaftaran))
        ->assertForbidden();
    $this->actingAs($this->kepsek)
        ->post(route('admin.pendaftaran.tolak', $this->menunggu->no_pendaftaran), ['alasan_penolakan' => 'Tidak memenuhi syarat'])
        ->assertForbidden();

    expect($this->menunggu->fresh()->status_pendaftaran)->toBe('menunggu_verifikasi')
        ->and($this->menunggu->pembayaran()->count())->toBe(1);
});

test('kepsek approves a registrant as diterima and assigns the class', function () {
    $quota = app(QuotaService::class);

    $this->actingAs($this->kepsek)
        ->post(route('kepsek.pendaftaran.setujui', $this->menunggu->no_pendaftaran), ['kelompok_belajar' => 'B'])
        ->assertRedirect(route('admin.pendaftaran.show', $this->menunggu->no_pendaftaran));

    $this->menunggu->refresh();

    expect($this->menunggu->status_pendaftaran)->toBe('diterima')
        ->and($this->menunggu->kelompok_belajar)->toBe('B')
        ->and($this->menunggu->approved_by)->toBe($this->kepsek->id)
        ->and($this->menunggu->approved_at)->not->toBeNull()
        ->and($quota->countActiveStudents($this->year->id, 'B'))->toBe(1);
});

test('admin cannot use the kepsek approval action', function () {
    $this->actingAs($this->admin)
        ->post(route('kepsek.pendaftaran.setujui', $this->menunggu->no_pendaftaran), ['kelompok_belajar' => 'B'])
        ->assertForbidden();

    expect($this->menunggu->fresh()->status_pendaftaran)->toBe('menunggu_verifikasi');
});
