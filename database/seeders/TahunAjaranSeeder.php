<?php

namespace Database\Seeders;

use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class TahunAjaranSeeder extends Seeder
{
    public function run(): void
    {
        $year = TahunAjaran::firstOrCreate(
            ['nama_tahun' => '2027/2028'],
            [
                'kuota_kelas_a' => 25,
                'kuota_kelas_b' => 55,
                'total_biaya' => 1300000,
                'is_active' => TahunAjaran::where('is_active', true)->doesntExist(),
            ]
        );

        // Do not overwrite operator-chosen quota or activation on re-run.
        if ($year->wasRecentlyCreated === false) {
            return;
        }
    }
}
