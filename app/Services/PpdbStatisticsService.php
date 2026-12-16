<?php

namespace App\Services;

use App\Models\GelombangPpdb;
use App\Models\PembayaranPpdb;
use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;

class PpdbStatisticsService
{
    public function __construct(private QuotaService $quota) {}

    /**
     * @return array<string, mixed>
     */
    public function forYear(TahunAjaran $year): array
    {
        $base = PendaftaranSiswa::where('tahun_ajaran_id', $year->id);

        $perStatus = (clone $base)
            ->selectRaw('status_pendaftaran, count(*) as jumlah')
            ->groupBy('status_pendaftaran')
            ->pluck('jumlah', 'status_pendaftaran');

        $perStatus = collect(['menunggu_verifikasi', 'terverifikasi', 'diterima', 'ditolak'])
            ->mapWithKeys(fn ($status) => [$status => (int) ($perStatus[$status] ?? 0)]);

        $perStatusBerkas = (clone $base)
            ->selectRaw('status_berkas, count(*) as jumlah')
            ->groupBy('status_berkas')
            ->pluck('jumlah', 'status_berkas');

        $perStatusBerkas = collect(['belum_dicek', 'kurang_berkas', 'lengkap'])
            ->mapWithKeys(fn ($status) => [$status => (int) ($perStatusBerkas[$status] ?? 0)]);

        $perGelombang = PendaftaranSiswa::query()
            ->where('pendaftaran_siswa.tahun_ajaran_id', $year->id)
            ->join('gelombang_ppdb', 'pendaftaran_siswa.gelombang_id', '=', 'gelombang_ppdb.id')
            ->selectRaw('gelombang_ppdb.nomor_gelombang, gelombang_ppdb.nama_gelombang, count(*) as jumlah')
            ->groupBy('gelombang_ppdb.id', 'gelombang_ppdb.nomor_gelombang', 'gelombang_ppdb.nama_gelombang')
            ->orderBy('gelombang_ppdb.nomor_gelombang')
            ->get();

        $perKelas = (clone $base)
            ->selectRaw('kelompok_belajar, count(*) as jumlah')
            ->groupBy('kelompok_belajar')
            ->pluck('jumlah', 'kelompok_belajar');

        $pembayaran = PembayaranPpdb::whereHas('pendaftaran', fn ($q) => $q->where('tahun_ajaran_id', $year->id));

        return [
            'tahun_ajaran' => $year,
            'total_pendaftar' => (clone $base)->count(),
            'per_status' => $perStatus,
            'per_status_berkas' => $perStatusBerkas,
            'per_gelombang' => $perGelombang,
            'per_kelas' => [
                'A' => (int) ($perKelas['A'] ?? 0),
                'B' => (int) ($perKelas['B'] ?? 0),
            ],
            'sisa_kursi' => [
                'A' => $this->quota->remainingSeats($year, 'A'),
                'B' => $this->quota->remainingSeats($year, 'B'),
            ],
            'total_diterima' => (int) (clone $pembayaran)->sum('nominal'),
            'total_terverifikasi' => (int) (clone $pembayaran)
                ->whereHas('pendaftaran', fn ($q) => $q->whereIn('status_pendaftaran', PendaftaranSiswa::SEAT_STATUSES))
                ->sum('nominal'),
        ];
    }
}
