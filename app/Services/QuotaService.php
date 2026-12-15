<?php

namespace App\Services;

use App\Exceptions\QuotaBelowActiveException;
use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class QuotaService
{
    private function columns(string $kelas): array
    {
        return match ($kelas) {
            'A' => ['kuota_kelas_a', 'kelas_a_buka'],
            'B' => ['kuota_kelas_b', 'kelas_b_buka'],
            default => throw new InvalidArgumentException('Kelas harus A atau B.'),
        };
    }

    public function countActiveStudents(int $tahunAjaranId, string $kelas): int
    {
        $this->columns($kelas);
        $students = PendaftaranSiswa::where('tahun_ajaran_id', $tahunAjaranId)
            ->where('kelompok_belajar', $kelas)
            ->whereIn('status_pendaftaran', PendaftaranSiswa::SEAT_STATUSES);

        // A locking read sees current registrations even inside an older MySQL transaction.
        if (DB::transactionLevel() > 0) {
            $students->sharedLock();
        }

        return $students->count();
    }

    public function remainingSeats(TahunAjaran $tahunAjaran, string $kelas): int
    {
        [$quota] = $this->columns($kelas);

        return max(0, $tahunAjaran->{$quota} - $this->countActiveStudents($tahunAjaran->id, $kelas));
    }

    public function syncClassStatus(TahunAjaran $tahunAjaran, ?string $kelas = null): void
    {
        $this->syncSeats([$tahunAjaran->id => $kelas === null ? ['A', 'B'] : [$kelas]]);
    }

    /** @param array<int, list<string>> $classesByYear */
    public function syncSeats(array $classesByYear): void
    {
        // Lock years in the same order for transfers in either direction.
        ksort($classesByYear);
        DB::transaction(function () use ($classesByYear) {
            foreach ($classesByYear as $id => $classes) {
                $year = TahunAjaran::lockForUpdate()->findOrFail($id);
                foreach ($classes as $class) {
                    [, $flag] = $this->columns($class);
                    $year->{$flag} = $this->remainingSeats($year, $class) > 0;
                }
                $year->save();
            }
        }, 3);
    }

    /**
     * Allocate a seat for a student in the given class.
     * Locks the tahun_ajaran row, checks capacity, and updates status flags atomically.
     */
    public function takeSeat(int $tahunAjaranId, string $kelas): void
    {
        [$quota, $flag] = $this->columns($kelas);

        DB::transaction(function () use ($tahunAjaranId, $kelas, $quota, $flag) {
            $year = TahunAjaran::lockForUpdate()->findOrFail($tahunAjaranId);
            $active = $this->countActiveStudents($year->id, $kelas);

            if ($active >= $year->{$quota}) {
                throw new RuntimeException("Kuota kelas {$kelas} telah penuh ({$active}/{$year->{$quota}}).");
            }

            $year->{$flag} = $year->{$quota} - $active > 1;
            $year->save();
        }, 3);
    }

    /**
     * Release a seat for a student in the given class.
     * Locks the tahun_ajaran row and updates status flags atomically.
     */
    public function releaseSeat(int $tahunAjaranId, string $kelas): void
    {
        [, $flag] = $this->columns($kelas);

        DB::transaction(function () use ($tahunAjaranId, $kelas, $flag) {
            $year = TahunAjaran::lockForUpdate()->findOrFail($tahunAjaranId);
            $active = $this->countActiveStudents($year->id, $kelas);
            [$quota] = $this->columns($kelas);

            $year->{$flag} = $year->{$quota} - $active > 0;
            $year->save();
        }, 3);
    }

    public function adjustQuota(int $tahunAjaranId, string $kelas, int $newQuota): void
    {
        [$quota, $flag] = $this->columns($kelas);

        DB::transaction(function () use ($tahunAjaranId, $kelas, $newQuota, $quota, $flag) {
            $year = TahunAjaran::lockForUpdate()->findOrFail($tahunAjaranId);
            $active = $this->countActiveStudents($year->id, $kelas);
            if ($newQuota < $active) {
                throw new QuotaBelowActiveException("Kuota baru tidak boleh lebih kecil dari jumlah siswa aktif ({$active})");
            }
            $year->{$quota} = $newQuota;
            $year->{$flag} = $newQuota > $active;
            $year->save();
        }, 3);
    }
}
