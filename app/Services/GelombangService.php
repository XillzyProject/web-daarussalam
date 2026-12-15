<?php

namespace App\Services;

use App\Models\GelombangPpdb;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GelombangService
{
    public function __construct(private QuotaService $quota) {}

    public function createDefaults(TahunAjaran $tahun): void
    {
        $year = (int) substr($tahun->nama_tahun, 0, 4);
        $previous = $year - 1;
        $schedule = [
            1 => ["$previous-10-01", "$previous-12-31"],
            2 => ["$year-01-01", "$year-03-31"],
            3 => ["$year-04-01", "$year-07-31"],
        ];
        foreach ($schedule as $number => [$start, $end]) {
            $tahun->gelombang()->firstOrCreate(['nomor_gelombang' => $number], [
                'nama_gelombang' => "Gelombang $number",
                'tanggal_mulai' => $start,
                'tanggal_selesai' => $end,
                'status_buka' => false,
            ]);
        }
    }

    public function update(GelombangPpdb $wave, array $data): void
    {
        DB::transaction(function () use ($wave, $data) {
            $waves = GelombangPpdb::where('tahun_ajaran_id', $wave->tahun_ajaran_id)
                ->orderBy('id')->lockForUpdate()->get();
            $current = $waves->findOrFail($wave->id);
            $number = $current->nomor_gelombang;
            $previous = $waves->firstWhere('nomor_gelombang', $number - 1);
            $next = $waves->firstWhere('nomor_gelombang', $number + 1);
            $errors = [];
            if ($previous && $data['tanggal_mulai'] <= $previous->tanggal_selesai->toDateString()) {
                $end = $previous->tanggal_selesai->locale('id');
                $errors['tanggal_mulai'] = "Gelombang {$previous->nomor_gelombang} berakhir pada {$end->isoFormat('D MMMM YYYY')}. "
                    ."Mulai Gelombang $number paling cepat {$end->addDay()->isoFormat('D MMMM YYYY')}.";
            }
            if ($next && $data['tanggal_selesai'] >= $next->tanggal_mulai->toDateString()) {
                $start = $next->tanggal_mulai->locale('id');
                $errors['tanggal_selesai'] = "Gelombang {$next->nomor_gelombang} dimulai pada {$start->isoFormat('D MMMM YYYY')}. "
                    ."Gelombang $number harus berakhir paling lambat {$start->subDay()->isoFormat('D MMMM YYYY')}.";
            }
            if ($errors) {
                throw ValidationException::withMessages($errors);
            }
            $current->update($data);
        }, 3);
    }

    public function canRegister(GelombangPpdb $wave, string $kelas): bool
    {
        $current = $wave->fresh('tahunAjaran');
        $today = now('Asia/Jakarta')->toDateString();

        return $current?->status_buka && $current->tahunAjaran->is_active
            && $current->tanggal_mulai->toDateString() <= $today
            && $today <= $current->tanggal_selesai->toDateString()
            && in_array($kelas, ['A', 'B'], true)
            && $this->quota->remainingSeats($current->tahunAjaran, $kelas) > 0;
    }
}
