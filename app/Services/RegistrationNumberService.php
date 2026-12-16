<?php

namespace App\Services;

use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\DB;

class RegistrationNumberService
{
    /**
     * Generate a unique registration number in format PPDB-YYYY-XXXXX
     * where YYYY is the year from the academic year and XXXXX is a 5-digit sequence.
     */
    public function generate(int $tahunAjaranId): string
    {
        $tahunAjaran = TahunAjaran::findOrFail($tahunAjaranId);

        // Extract year from nama_tahun (format: "2027/2028" -> "2027")
        $year = $this->extractYear($tahunAjaran->nama_tahun);

        // Lock the sequence range inside the transaction so concurrent registrations
        // cannot compute the same number; the caller supplies the enclosing transaction.
        return DB::transaction(function () use ($year, $tahunAjaranId) {
            // withTrashed(): soft-deleted rows still hold a unique index on no_pendaftaran,
            // so their numbers must be counted to avoid re-issuing them.
            if (DB::transactionLevel() === 0) {
                $maxSequence = PendaftaranSiswa::withTrashed()
                    ->where('tahun_ajaran_id', $tahunAjaranId)
                    ->where('no_pendaftaran', 'LIKE', "PPDB-{$year}-%")
                    ->lockForUpdate()
                    ->max('no_pendaftaran');
            } else {
                $maxSequence = PendaftaranSiswa::withTrashed()
                    ->where('tahun_ajaran_id', $tahunAjaranId)
                    ->where('no_pendaftaran', 'LIKE', "PPDB-{$year}-%")
                    ->max('no_pendaftaran');
            }

            if ($maxSequence) {
                // Extract the numeric part and increment
                $lastNumber = (int) substr($maxSequence, -5);
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }

            // Format as 5-digit sequence
            $sequence = str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT);

            return "PPDB-{$year}-{$sequence}";
        }, 3);
    }

    /**
     * Extract the starting year from academic year name (e.g., "2027/2028" -> 2027)
     */
    private function extractYear(string $namaTahun): string
    {
        $parts = explode('/', $namaTahun);
        return $parts[0] ?? date('Y');
    }
}