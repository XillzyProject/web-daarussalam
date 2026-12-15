<?php

namespace App\Services;

use App\Exceptions\QuotaBelowActiveException;
use App\Models\TahunAjaran;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class TahunAjaranService
{
    public function __construct(private QuotaService $quota, private GelombangService $waves) {}

    public function save(array $data, ?TahunAjaran $year = null): void
    {
        DB::transaction(function () use ($data, $year) {
            if (! empty($data['is_active'])) {
                // Serialize competing activations before changing either year's status.
                TahunAjaran::orderBy('id')->lockForUpdate()->get(['id']);
                TahunAjaran::where('is_active', true)->when($year, fn ($query) => $query->whereKeyNot($year->id))
                    ->update(['is_active' => false]);
            }

            if (! $year) {
                $created = TahunAjaran::create($data);
                $this->quota->syncClassStatus($created);
                $this->waves->createDefaults($created);

                return;
            }

            $current = TahunAjaran::lockForUpdate()->findOrFail($year->id);
            $current->update(Arr::only($data, ['nama_tahun', 'total_biaya', 'is_active']));
            foreach (['A' => 'kuota_kelas_a', 'B' => 'kuota_kelas_b'] as $kelas => $field) {
                if ((int) $data[$field] === $current->$field) {
                    continue;
                }
                try {
                    $this->quota->adjustQuota($current->id, $kelas, (int) $data[$field]);
                } catch (QuotaBelowActiveException $exception) {
                    throw ValidationException::withMessages([$field => $exception->getMessage()]);
                }
            }
        }, 3);
    }

    public function delete(TahunAjaran $year): void
    {
        DB::transaction(function () use ($year) {
            $current = TahunAjaran::lockForUpdate()->findOrFail($year->id);
            if ($current->is_active) {
                throw ValidationException::withMessages(['tahun_ajaran' => 'Tahun ajaran aktif tidak boleh dihapus.']);
            }
            if ($current->pendaftaran()->withTrashed()->exists()) {
                throw ValidationException::withMessages(['tahun_ajaran' => 'Tahun ajaran yang sudah memiliki data pendaftaran tidak boleh dihapus.']);
            }
            $current->delete(); // The foreign key cascades to this year's waves.
        }, 3);
    }
}
