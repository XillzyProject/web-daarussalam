<?php

namespace Database\Seeders;

use App\Models\TahunAjaran;
use App\Services\GelombangService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GelombangPpdbSeeder extends Seeder
{
    public function run(GelombangService $waves): void
    {
        DB::transaction(function () use ($waves) {
            $year = TahunAjaran::where('nama_tahun', '2027/2028')->lockForUpdate()->first();
            if (! $year) {
                $this->command?->warn('Tahun Ajaran 2027/2028 not found. Run TahunAjaranSeeder first.');

                return;
            }

            $waves->createDefaults($year);
        });
    }
}
