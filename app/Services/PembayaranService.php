<?php

namespace App\Services;

use App\Models\PembayaranPpdb;
use App\Models\PendaftaranSiswa;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PembayaranService
{
    public const TAHAP = ['pembayaran_1' => 1, 'cicilan_2' => 2, 'pelunasan' => 3];

    public function __construct(private QuotaService $quota) {}

    public function record(PendaftaranSiswa $pendaftaran, array $data, int $userId): PembayaranPpdb
    {
        return DB::transaction(fn () => $pendaftaran->pembayaran()->create([
            'user_id' => $userId,
            'kategori_pembayaran' => $data['kategori_pembayaran'],
            'tahap_ke' => self::TAHAP[$data['kategori_pembayaran']],
            'nominal' => $data['nominal'],
            'metode_bayar' => $data['metode_bayar'],
            'tanggal_bayar' => $data['tanggal_bayar'],
            'catatan' => $data['catatan'] ?? null,
        ]));
    }

    public function verify(PendaftaranSiswa $pendaftaran, int $userId): PendaftaranSiswa
    {
        return DB::transaction(function () use ($pendaftaran, $userId) {
            if (! $pendaftaran->pembayaran()->where('kategori_pembayaran', 'pembayaran_1')->exists()) {
                throw new RuntimeException('Pembayaran pertama belum dicatat.');
            }

            if ($pendaftaran->status_pendaftaran === 'ditolak') {
                throw new RuntimeException('Pendaftar sudah ditolak.');
            }

            // Already occupying a seat: never cut a second seat (edge case US2).
            if (in_array($pendaftaran->status_pendaftaran, PendaftaranSiswa::SEAT_STATUSES, true)) {
                return $pendaftaran;
            }

            // Count-based capacity check must run before the status change (research D1).
            $this->quota->takeSeat($pendaftaran->tahun_ajaran_id, $pendaftaran->kelompok_belajar);

            $pendaftaran->update([
                'status_pendaftaran' => 'terverifikasi',
                'verified_by' => $userId,
                'verified_at' => now(),
            ]);

            return $pendaftaran;
        });
    }

    public function totalDibayar(PendaftaranSiswa $pendaftaran): int
    {
        return (int) $pendaftaran->pembayaran()->sum('nominal');
    }

    public function sisaTagihan(PendaftaranSiswa $pendaftaran): int
    {
        return max(0, (int) $pendaftaran->tahunAjaran->total_biaya - $this->totalDibayar($pendaftaran));
    }

    /**
     * Payment recap for one academic year (all stages, all statuses).
     */
    public function rekap(\App\Models\TahunAjaran $tahunAjaran)
    {
        return PembayaranPpdb::with(['pendaftaran', 'user'])
            ->whereHas('pendaftaran', fn ($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
            ->orderBy('tanggal_bayar')
            ->orderBy('id')
            ->get();
    }
}
