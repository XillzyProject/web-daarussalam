<?php

use App\Models\GelombangPpdb;
use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Services\QuotaService;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->group('bb04');

beforeEach(function () {
    $this->quota = app(QuotaService::class);
    $this->year = TahunAjaran::factory()->create([
        'kuota_kelas_a' => 1, 'kuota_kelas_b' => 1, 'is_active' => true,
    ])->refresh();
    $this->wave = GelombangPpdb::factory()->create(['tahun_ajaran_id' => $this->year->id]);
});

function bb04Student(TahunAjaran $year, string $class, string $status = 'diterima'): PendaftaranSiswa
{
    return PendaftaranSiswa::factory()->create([
        'tahun_ajaran_id' => $year->id,
        'gelombang_id' => $year->gelombang()->firstOrFail()->id,
        'kelompok_belajar' => $class,
        'status_pendaftaran' => $status,
    ]);
}

test('only live verified and accepted registrations in the target year and class set the lower bound', function () {
    $other = TahunAjaran::factory()->create();
    GelombangPpdb::factory()->create(['tahun_ajaran_id' => $other->id]);
    bb04Student($other, 'A');
    bb04Student($this->year, 'B');
    bb04Student($this->year, 'A', 'ditolak');
    bb04Student($this->year, 'A', 'menunggu_verifikasi');
    bb04Student($this->year, 'A')->delete();
    $this->quota->adjustQuota($this->year->id, 'A', 25);
    foreach (range(1, 20) as $i) {
        bb04Student($this->year, 'A', $i % 2 ? 'terverifikasi' : 'diterima');
    }
    $this->quota->adjustQuota($this->year->id, 'A', 22);
    $year = $this->year->fresh();
    expect($this->quota->countActiveStudents($year->id, 'A'))->toBe(20)
        ->and($this->quota->remainingSeats($year, 'A'))->toBe(2);
    $before = $year->fresh()->getAttributes();
    expect(fn () => $this->quota->adjustQuota($year->id, 'A', 15))
        ->toThrow(RuntimeException::class, 'Kuota baru tidak boleh lebih kecil dari jumlah siswa aktif (20)');
    expect($year->fresh()->getAttributes())->toBe($before);
});

test('quota equality closes and increasing reopens only the selected class', function (string $class, string $flag, string $other) {
    $this->year->update([$other => false]); // Detect unintended recalculation of the other class.
    $wave = $this->wave->fresh()->getAttributes();
    bb04Student($this->year, $class);
    expect($this->year->refresh()->{$flag})->toBeFalse()->and($this->year->{$other})->toBeFalse();
    $this->quota->adjustQuota($this->year->id, $class, 2);
    expect($this->year->refresh()->{$flag})->toBeTrue()->and($this->year->{$other})->toBeFalse();
    $this->quota->adjustQuota($this->year->id, $class, 1);
    expect($this->year->refresh()->{$flag})->toBeFalse()->and($this->year->{$other})->toBeFalse()
        ->and($this->year->is_active)->toBeTrue()->and($this->wave->fresh()->getAttributes())->toBe($wave);
})->with([['A', 'kelas_a_buka', 'kelas_b_buka'], ['B', 'kelas_b_buka', 'kelas_a_buka']]);

test('registration transitions, deletion and restoration immediately persist availability', function (string $class, string $flag) {
    $student = bb04Student($this->year, $class, 'menunggu_verifikasi');
    expect($this->year->fresh()->{$flag})->toBeTrue();
    $student->update(['status_pendaftaran' => 'terverifikasi']);
    expect($this->year->fresh()->{$flag})->toBeFalse();
    $student->delete();
    expect($this->year->fresh()->{$flag})->toBeTrue();
    $student->restore();
    expect($this->year->fresh()->{$flag})->toBeFalse();
    $student->update(['status_pendaftaran' => 'ditolak']);
    expect($this->year->fresh()->{$flag})->toBeTrue();
})->with([['A', 'kelas_a_buka'], ['B', 'kelas_b_buka']]);

test('moving an active student updates both former and new seats', function () {
    $student = bb04Student($this->year, 'A');
    $student->update(['kelompok_belajar' => 'B']);
    expect($this->year->refresh()->kelas_a_buka)->toBeTrue()->and($this->year->kelas_b_buka)->toBeFalse();
    $other = TahunAjaran::factory()->create(['kuota_kelas_b' => 1]);
    $wave = GelombangPpdb::factory()->create(['tahun_ajaran_id' => $other->id]);
    $student->update(['tahun_ajaran_id' => $other->id, 'gelombang_id' => $wave->id]);
    expect($this->year->fresh()->kelas_b_buka)->toBeTrue()->and($other->fresh()->kelas_b_buka)->toBeFalse();
});

test('initialization syncs both flags and stale snapshots cannot overwrite newer quotas', function () {
    $this->year->update(['kuota_kelas_a' => 0, 'kelas_b_buka' => false]);
    $this->quota->syncClassStatus($this->year);
    expect($this->year->refresh()->kelas_a_buka)->toBeFalse()->and($this->year->kelas_b_buka)->toBeTrue();
    $this->quota->adjustQuota($this->year->id, 'A', 2);
    $this->quota->adjustQuota($this->year->id, 'B', 0);
    $this->quota->syncClassStatus($this->year, 'A');
    expect($this->year->refresh()->kelas_a_buka)->toBeTrue()->and($this->year->kuota_kelas_a)->toBe(2)
        ->and($this->year->kelas_b_buka)->toBeFalse();
});

test('MySQL serializes competing quota calculations by locking the year before counting', function (string $operation) {
    if (DB::getDriverName() !== 'mysql') {
        $this->markTestSkipped('Requires MySQL row locks.');
    }
    $depth = DB::transactionLevel();
    $queries = [];
    DB::listen(function (QueryExecuted $event) use (&$queries) {
        $queries[] = [strtolower($event->sql), $event->connection->transactionLevel(), $event->bindings];
    });
    if ($operation === 'adjust') {
        $this->quota->adjustQuota($this->year->id, 'A', 0);
    } else {
        $this->quota->syncClassStatus($this->year, 'A');
    }
    expect($queries[0][0])->toContain('tahun_ajaran', 'for update')
        ->and($queries[0][2])->toContain($this->year->id)
        ->and($queries[0][1])->toBeGreaterThan($depth)
        ->and($queries[1][0])->toContain('pendaftaran_siswa')
        ->and($queries[1][1])->toBe($queries[0][1]);
})->with(['adjust', 'sync']);

test('a second MySQL connection cannot adjust a locked year', function () {
    if (DB::getDriverName() !== 'mysql') {
        $this->markTestSkipped('Requires MySQL row locks.');
    }

    // RefreshDatabase holds the first adjustment open until the test rolls back.
    $this->quota->adjustQuota($this->year->id, 'A', 2);
    $second = DB::connectUsing('bb04_competitor', DB::connection()->getConfig());
    try {
        $second->statement('SET SESSION innodb_lock_wait_timeout = 1');
        DB::usingConnection('bb04_competitor', function () {
            $this->quota->adjustQuota($this->year->id, 'A', 3);
        });
        $this->fail('The competing adjustment bypassed the year lock.');
    } catch (QueryException $exception) {
        expect($exception->errorInfo[1])->toBe(1205)
            ->and(strtolower($exception->getSql()))->toContain('tahun_ajaran', 'for update');
    } finally {
        DB::purge('bb04_competitor');
    }
    expect($this->year->fresh()->kuota_kelas_a)->toBe(2);
});

test('admin edits class B and sees persisted values and lower bound feedback', function () {
    $this->actingAs(User::factory()->create(['peran' => 'admin']));
    $edit = route('admin.quota.edit', $this->year);
    $update = route('admin.quota.update', $this->year);
    bb04Student($this->year, 'B');
    $this->get($edit)->assertOk()->assertSee($update)->assertSeeText(['Kelas A', 'Kelas B', 'Tutup']);
    $this->from($edit)->put($update, ['kelas' => 'B', 'kuota' => 0])->assertRedirect($edit)
        ->assertSessionHasErrors(['kuota' => 'Kuota baru tidak boleh lebih kecil dari jumlah siswa aktif (1)']);
    expect($this->year->fresh()->kuota_kelas_b)->toBe(1);
    $this->put($update, ['kelas' => 'B', 'kuota' => 7])->assertRedirect(route('admin.tahun-ajaran.index'));
    $this->get($edit)->assertOk()->assertSee('value="7"', false)->assertDontSeeText('Tutup');
});

test('invalid quota input leaves the year unchanged', function ($class, $quota, string $field) {
    $this->actingAs(User::factory()->create(['peran' => 'admin']))
        ->put(route('admin.quota.update', $this->year), ['kelas' => $class, 'kuota' => $quota])
        ->assertSessionHasErrors($field);
    expect($this->year->fresh()->getAttributes())->toBe($this->year->getAttributes());
})->with([['C', 3, 'kelas'], [null, 3, 'kelas'], ['B', -1, 'kuota'], ['A', 1.5, 'kuota'], ['B', null, 'kuota'], ['A', 2147483648, 'kuota']]);

test('invalid class cannot fall through to class B', function () {
    expect(fn () => $this->quota->adjustQuota($this->year->id, 'C', 3))->toThrow(InvalidArgumentException::class);
    expect($this->year->fresh()->kuota_kelas_b)->toBe(1);
});

test('kepsek cannot read or change quotas', function () {
    $this->actingAs(User::factory()->create(['peran' => 'kepsek']));
    $this->get(route('admin.quota.edit', $this->year))->assertForbidden();
    $this->put(route('admin.quota.update', $this->year), ['kelas' => 'A', 'kuota' => 3])->assertForbidden();
    expect($this->year->fresh()->kuota_kelas_a)->toBe(1);
});

test('takeSeat allocates a seat and updates class status within a locked transaction', function () {
    expect($this->year->fresh()->kelas_a_buka)->toBeTrue();
    $this->quota->takeSeat($this->year->id, 'A');
    expect($this->year->fresh()->kelas_a_buka)->toBeFalse();
    expect($this->quota->countActiveStudents($this->year->id, 'A'))->toBe(0);
    expect($this->quota->remainingSeats($this->year->fresh(), 'A'))->toBe(1);
});

test('takeSeat throws when quota is exhausted', function () {
    bb04Student($this->year, 'A');
    expect($this->year->fresh()->kelas_a_buka)->toBeFalse();
    expect(fn () => $this->quota->takeSeat($this->year->id, 'A'))
        ->toThrow(RuntimeException::class, 'Kuota kelas A telah penuh (1/1).');
});

test('releaseSeat releases a seat and updates class status within a locked transaction', function () {
    $student = bb04Student($this->year, 'A');
    expect($this->year->fresh()->kelas_a_buka)->toBeFalse();
    // releaseSeat recalculates based on current active count (still 1)
    $this->quota->releaseSeat($this->year->id, 'A');
    expect($this->year->fresh()->kelas_a_buka)->toBeFalse();
    // After student is deleted, releaseSeat will open the class
    $student->delete();
    $this->quota->releaseSeat($this->year->id, 'A');
    expect($this->year->fresh()->kelas_a_buka)->toBeTrue();
    expect($this->quota->remainingSeats($this->year->fresh(), 'A'))->toBe(1);
});

test('takeSeat and releaseSeat use row locking to serialize concurrent seat changes', function () {
    if (DB::getDriverName() !== 'mysql') {
        $this->markTestSkipped('Requires MySQL row locks.');
    }
    $depth = DB::transactionLevel();
    $queries = [];
    DB::listen(function (QueryExecuted $event) use (&$queries) {
        $queries[] = [strtolower($event->sql), $event->connection->transactionLevel(), $event->bindings];
    });
    $this->quota->takeSeat($this->year->id, 'A');
    expect($queries[0][0])->toContain('tahun_ajaran', 'for update')
        ->and($queries[0][2])->toContain($this->year->id)
        ->and($queries[0][1])->toBeGreaterThan($depth)
        ->and($queries[1][0])->toContain('pendaftaran_siswa')
        ->and($queries[1][1])->toBe($queries[0][1]);
});

test('a second MySQL connection cannot take a seat on a locked year', function () {
    if (DB::getDriverName() !== 'mysql') {
        $this->markTestSkipped('Requires MySQL row locks.');
    }
    $this->quota->takeSeat($this->year->id, 'A');
    $second = DB::connectUsing('bb04_competitor', DB::connection()->getConfig());
    try {
        $second->statement('SET SESSION innodb_lock_wait_timeout = 1');
        DB::usingConnection('bb04_competitor', function () {
            $this->quota->takeSeat($this->year->id, 'A');
        });
        $this->fail('The competing seat allocation bypassed the year lock.');
    } catch (QueryException $exception) {
        expect($exception->errorInfo[1])->toBe(1205)
            ->and(strtolower($exception->getSql()))->toContain('tahun_ajaran', 'for update');
    } finally {
        DB::purge('bb04_competitor');
    }
    expect($this->year->fresh()->kelas_a_buka)->toBeFalse();
});
