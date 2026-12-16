<?php

namespace App\Services;

use App\Models\OrangTuaSiswa;
use App\Models\PendaftaranSiswa;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Admin-side registration operations. Seat bookkeeping is delegated to the
 * PendaftaranSiswa model hooks (saved/deleted -> QuotaService::syncSeats), so this
 * service only opens one transaction per operation and never double-releases seats.
 */
class PendaftaranService
{
    private const STUDENT_FIELDS = [
        'kelompok_belajar', 'ukuran_seragam', 'nama_lengkap', 'nama_panggilan', 'nik_anak',
        'no_akta_lahir', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'anak_ke',
        'jumlah_saudara', 'alamat_lengkap',
    ];

    private const PARENT_FIELDS = [
        'no_kk', 'nama_ayah', 'nik_ayah', 'pekerjaan_ayah', 'penghasilan_ayah',
        'nama_ibu', 'nik_ibu', 'pekerjaan_ibu', 'penghasilan_ibu', 'no_hp_wa',
    ];

    public function __construct(private QuotaService $quota, private RegistrationNumberService $numbers) {}

    public function createOffline(array $data): PendaftaranSiswa
    {
        return DB::transaction(function () use ($data) {
            $pendaftaran = PendaftaranSiswa::create([
                'no_pendaftaran' => $this->numbers->generate($data['tahun_ajaran_id']),
                ...Arr::only($data, self::STUDENT_FIELDS),
                'tahun_ajaran_id' => $data['tahun_ajaran_id'],
                'gelombang_id' => $data['gelombang_id'],
                'jalur_daftar' => 'offline',
                'status_berkas' => 'belum_dicek',
                'status_pendaftaran' => 'menunggu_verifikasi',
                'is_active' => 1,
            ]);

            OrangTuaSiswa::create([
                'pendaftaran_id' => $pendaftaran->id,
                ...Arr::only($data, self::PARENT_FIELDS),
            ]);

            return $pendaftaran;
        });
    }

    public function update(PendaftaranSiswa $pendaftaran, array $data): PendaftaranSiswa
    {
        return DB::transaction(function () use ($pendaftaran, $data) {
            $newClass = $data['kelompok_belajar'];
            $movingSeat = in_array($pendaftaran->status_pendaftaran, PendaftaranSiswa::SEAT_STATUSES, true)
                && $newClass !== $pendaftaran->kelompok_belajar;

            if ($movingSeat && $this->quota->remainingSeats($pendaftaran->tahunAjaran, $newClass) < 1) {
                $kuota = $newClass === 'A' ? $pendaftaran->tahunAjaran->kuota_kelas_a : $pendaftaran->tahunAjaran->kuota_kelas_b;

                throw new RuntimeException("Kuota kelas {$newClass} telah penuh ({$kuota}/{$kuota}).");
            }

            $pendaftaran->update(Arr::only($data, self::STUDENT_FIELDS));

            $pendaftaran->orangTua()->updateOrCreate(
                ['pendaftaran_id' => $pendaftaran->id],
                Arr::only($data, self::PARENT_FIELDS)
            );

            return $pendaftaran;
        });
    }

    public function updateBerkas(PendaftaranSiswa $pendaftaran, string $status, ?string $catatan): PendaftaranSiswa
    {
        $pendaftaran->update([
            'status_berkas' => $status,
            'catatan_kekurangan' => $status === 'kurang_berkas' ? $catatan : null,
        ]);

        return $pendaftaran;
    }

    public function reject(PendaftaranSiswa $pendaftaran, string $alasan): PendaftaranSiswa
    {
        if ($pendaftaran->status_pendaftaran === 'ditolak') {
            throw new RuntimeException('Pendaftar sudah berstatus ditolak.');
        }

        return DB::transaction(function () use ($pendaftaran, $alasan) {
            // Seat release happens through the model's saved hook (syncSeats).
            $pendaftaran->update([
                'status_pendaftaran' => 'ditolak',
                'alasan_penolakan' => $alasan,
            ]);

            return $pendaftaran;
        });
    }

    public function approve(PendaftaranSiswa $pendaftaran, string $kelas, int $userId): PendaftaranSiswa
    {
        if ($pendaftaran->status_pendaftaran === 'ditolak') {
            throw new RuntimeException('Pendaftar sudah ditolak dan tidak dapat disetujui.');
        }

        return DB::transaction(function () use ($pendaftaran, $kelas, $userId) {
            $consumesSeat = ! in_array($pendaftaran->status_pendaftaran, PendaftaranSiswa::SEAT_STATUSES, true);

            if ($consumesSeat) {
                // takeSeat() counts rows, so it must run before the status change (research D1).
                $this->quota->takeSeat($pendaftaran->tahun_ajaran_id, $kelas);
            } elseif ($kelas !== $pendaftaran->kelompok_belajar
                && $this->quota->remainingSeats($pendaftaran->tahunAjaran, $kelas) < 1) {
                throw new RuntimeException("Kuota kelas {$kelas} telah penuh.");
            }

            $pendaftaran->update([
                'status_pendaftaran' => 'diterima',
                'kelompok_belajar' => $kelas,
                'approved_by' => $userId,
                'approved_at' => now(),
            ]);

            return $pendaftaran;
        });
    }

    public function softDelete(PendaftaranSiswa $pendaftaran): void
    {
        DB::transaction(fn () => $pendaftaran->delete());
    }
}
