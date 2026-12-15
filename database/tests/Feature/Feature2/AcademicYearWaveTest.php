<?php

use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Services\GelombangService;
use Database\Seeders\GelombangPpdbSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->group('bb03');

beforeEach(function () {
    $this->actingAs(User::factory()->create(['peran' => 'admin']));
    $this->data = [
        'nama_tahun' => '2028/2029',
        'kuota_kelas_a' => 30,
        'kuota_kelas_b' => 60,
        'total_biaya' => 1500000,
    ];
    $this->post(route('admin.tahun-ajaran.store'), $this->data)
        ->assertSessionHasNoErrors()->assertRedirectToRoute('admin.tahun-ajaran.index');
    $this->year = TahunAjaran::where('nama_tahun', '2028/2029')->sole();
    $this->waves = $this->year->gelombang()->orderBy('nomor_gelombang')->get()->keyBy('nomor_gelombang');
});

test('admin sees three closed waves and can only edit existing waves', function () {
    expect($this->year->is_active)->toBeFalse()
        ->and($this->waves->map(fn ($wave) => [
            $wave->tanggal_mulai->toDateString(), $wave->tanggal_selesai->toDateString(), $wave->status_buka,
        ])->all())->toBe([
            1 => ['2027-10-01', '2027-12-31', false],
            2 => ['2028-01-01', '2028-03-31', false],
            3 => ['2028-04-01', '2028-07-31', false],
        ]);
    $this->get(route('admin.tahun-ajaran.index'))->assertOk()->assertSee('2028/2029');
    $this->get(route('admin.tahun-ajaran.create'))->assertOk()->assertSee('kuota_kelas_a');
    $this->get(route('admin.tahun-ajaran.edit', $this->year))->assertOk()->assertSee('1500000');
    $this->get(route('admin.gelombang.index'))->assertOk()->assertSeeInOrder(['Gelombang 1', 'Gelombang 2', 'Gelombang 3']);
    $this->get(route('admin.gelombang.edit', $this->waves[1]))->assertOk()->assertSee('2027-10-01');
    $this->post('/admin/gelombang')->assertStatus(405);
    $this->delete('/admin/gelombang/'.$this->waves[1]->id)->assertStatus(405);
    expect($this->year->gelombang()->count())->toBe(3);
});

test('activation switches years, updates fees and protects the active year', function () {
    $this->post(route('admin.tahun-ajaran.store'), ['nama_tahun' => '2027/2028', 'is_active' => 1, 'kuota_kelas_b' => 0] + $this->data)
        ->assertSessionHasNoErrors();
    $old = TahunAjaran::where('is_active', true)->sole();
    expect($old->kelas_b_buka)->toBeFalse();
    $this->put(route('admin.tahun-ajaran.update', $this->year), ['is_active' => 1, 'total_biaya' => 1600000] + $this->data)
        ->assertSessionHasNoErrors()->assertRedirectToRoute('admin.tahun-ajaran.index');
    expect(TahunAjaran::where('is_active', true)->sole()->id)->toBe($this->year->id)
        ->and($this->year->refresh()->total_biaya)->toBe(1600000);
    $this->delete(route('admin.tahun-ajaran.destroy', $this->year))->assertSessionHasErrors('tahun_ajaran');
    $this->delete(route('admin.tahun-ajaran.destroy', $old))->assertRedirectToRoute('admin.tahun-ajaran.index');
    $this->assertModelMissing($old);
    $this->assertDatabaseCount('gelombang_ppdb', 3);
});

test('invalid second quota rolls back year changes and registration history prevents deletion', function () {
    $student = PendaftaranSiswa::factory()->create(['kelompok_belajar' => 'B', 'status_pendaftaran' => 'diterima']);
    $this->put(route('admin.tahun-ajaran.update', $this->year), [
        'is_active' => 1, 'kuota_kelas_a' => 0, 'kuota_kelas_b' => 0, 'total_biaya' => 0,
    ] + $this->data)->assertSessionHasErrors('kuota_kelas_b');
    expect($this->year->refresh()->only(array_keys($this->data)))->toBe($this->data)
        ->and($this->year->is_active)->toBeFalse()->and($this->year->kelas_a_buka)->toBeTrue();
    $student->delete();
    $this->delete(route('admin.tahun-ajaran.destroy', $this->year))->assertSessionHasErrors('tahun_ajaran');
    expect($this->year->gelombang()->count())->toBe(3);
});

test('manual status and inclusive Jakarta dates govern eligibility', function () {
    $wave = $this->waves[1];
    $service = app(GelombangService::class);
    $this->year->update(['is_active' => true]);
    foreach ([1, 0] as $open) {
        $this->put(route('admin.gelombang.update', $wave), [
            'tanggal_mulai' => '2027-10-01', 'tanggal_selesai' => '2027-12-31', 'status_buka' => $open,
        ])->assertSessionHasNoErrors()->assertRedirectToRoute('admin.gelombang.index');
        expect($wave->refresh()->status_buka)->toBe((bool) $open);
        foreach (['2027-09-30' => false, '2027-10-01' => true, '2027-11-15' => true, '2027-12-31' => true, '2028-01-01' => false] as $day => $inside) {
            $this->travelTo(Carbon::parse($day, 'Asia/Jakarta'));
            expect($service->canRegister($wave, 'A'))->toBe($open && $inside);
        }
    }
});

test('changing dates preserves manual status and requires an active year and seats in the chosen class', function () {
    $this->travelTo(Carbon::parse('2027-09-30 23:59', 'Asia/Jakarta'));
    $wave = $this->waves[1];
    $service = app(GelombangService::class);
    $dates = ['tanggal_mulai' => '2027-09-30', 'tanggal_selesai' => '2027-12-31'];
    $this->put(route('admin.gelombang.update', $wave), $dates)->assertSessionHasNoErrors();
    expect($wave->refresh()->status_buka)->toBeFalse();
    $this->put(route('admin.gelombang.update', $wave), $dates + ['status_buka' => 1, 'nomor_gelombang' => 4])->assertSessionHasNoErrors();
    expect($service->canRegister($wave->refresh(), 'A'))->toBeFalse();
    $this->put(route('admin.tahun-ajaran.update', $this->year), ['is_active' => 1, 'kuota_kelas_b' => 0] + $this->data)->assertSessionHasNoErrors();
    expect($service->canRegister($wave, 'A'))->toBeTrue()->and($service->canRegister($wave, 'B'))->toBeFalse()
        ->and($wave->nomor_gelombang)->toBe(1);
    $url = route('admin.gelombang.update', $wave);
    $this->put($url, $dates + ['status_buka' => 0])->assertSessionHasNoErrors();
    expect($service->canRegister($wave, 'A'))->toBeFalse();
    $this->put($url, $dates + ['status_buka' => 1])->assertSessionHasNoErrors();
    expect($service->canRegister($wave, 'A'))->toBeTrue();
    $this->put($url, ['tanggal_mulai' => '2027-10-01'] + $dates)->assertSessionHasNoErrors();
    expect($service->canRegister($wave, 'A'))->toBeFalse();
    $this->put($url, $dates)->assertSessionHasNoErrors();
    expect($service->canRegister($wave, 'A'))->toBeTrue();
    $this->get(route('admin.gelombang.index'))->assertSee('2027-09-30');
    foreach ([2, 3] as $number) {
        expect($this->waves[$number]->fresh()->getAttributes())->toBe($this->waves[$number]->getAttributes());
    }
});

test('invalid year and wave inputs leave the saved schedule intact', function () {
    $this->post(route('admin.tahun-ajaran.store'), $this->data)->assertSessionHasErrors('nama_tahun');
    $this->post(route('admin.tahun-ajaran.store'), [
        'nama_tahun' => '2028/2030', 'kuota_kelas_a' => -1, 'total_biaya' => -1,
    ] + $this->data)->assertSessionHasErrors(['nama_tahun', 'kuota_kelas_a', 'total_biaya']);
    $wave = $this->waves[1];
    $this->put(route('admin.gelombang.update', $wave), [
        'tanggal_mulai' => '2027-12-01', 'tanggal_selesai' => '2027-11-30', 'status_buka' => 2,
    ])->assertSessionHasErrors(['tanggal_selesai', 'status_buka']);
    expect($wave->fresh()->getAttributes())->toBe($wave->getAttributes());
    $this->assertDatabaseCount('gelombang_ppdb', 3);
});

test('both closed neighbors constrain the middle wave and failed changes persist nothing', function () {
    $wave = $this->waves[2];
    foreach ([['2027-12-31', '2028-04-01'], ['2027-12-20', '2028-04-05']] as [$start, $end]) {
        $this->put(route('admin.gelombang.update', $wave), [
            'tanggal_mulai' => $start, 'tanggal_selesai' => $end, 'status_buka' => 1,
        ])->assertSessionHasErrors([
            'tanggal_mulai' => 'Gelombang 1 berakhir pada 31 Desember 2027. Mulai Gelombang 2 paling cepat 1 Januari 2028.',
            'tanggal_selesai' => 'Gelombang 3 dimulai pada 1 April 2028. Gelombang 2 harus berakhir paling lambat 31 Maret 2028.',
        ]);
        expect($wave->fresh()->getAttributes())->toBe($wave->getAttributes());
    }
});

test('next day and gaps are allowed for both pairs', function (int $number, string $start, string $end) {
    $wave = $this->waves[$number];
    $this->put(route('admin.gelombang.update', $wave), ['tanggal_mulai' => $start, 'tanggal_selesai' => $end])
        ->assertSessionHasNoErrors()->assertRedirectToRoute('admin.gelombang.index');
    expect($wave->refresh()->tanggal_mulai->toDateString())->toBe($start);
})->with([[2, '2028-01-01', '2028-03-31'], [2, '2028-01-05', '2028-03-31'], [3, '2028-04-01', '2028-07-31'], [3, '2028-04-05', '2028-07-31']]);

test('kepsek cannot create or edit years or waves', function () {
    $this->actingAs(User::factory()->create(['peran' => 'kepsek']));
    $this->post(route('admin.tahun-ajaran.store'), $this->data)->assertForbidden();
    $this->put(route('admin.tahun-ajaran.update', $this->year), $this->data)->assertForbidden();
    $this->put(route('admin.gelombang.update', $this->waves[1]))->assertForbidden();
});

test('seeding uses the previous October and preserves operator edits on rerun', function () {
    $year = TahunAjaran::create(['nama_tahun' => '2027/2028']);
    $this->seed(GelombangPpdbSeeder::class);
    $first = $year->gelombang()->where('nomor_gelombang', 1)->sole();
    expect($first->tanggal_mulai->toDateString())->toBe('2026-10-01');
    $first->update(['tanggal_mulai' => '2026-09-01', 'status_buka' => true]);
    $this->seed(GelombangPpdbSeeder::class);
    expect($year->gelombang()->count())->toBe(3)->and($first->refresh()->status_buka)->toBeTrue()
        ->and($first->tanggal_mulai->toDateString())->toBe('2026-09-01');
});
