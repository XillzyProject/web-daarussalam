<?php

namespace Database\Factories;

use App\Models\GelombangPpdb;
use App\Models\TahunAjaran;
use Illuminate\Database\Eloquent\Factories\Factory;

class GelombangPpdbFactory extends Factory
{
    protected $model = GelombangPpdb::class;

    public function definition(): array
    {
        // Use a random number 1-3 for nomor_gelombang
        $nomor = $this->faker->numberBetween(1, 3);
        
        $startYear = 2027;
        $startMonth = 10;
        $endMonth = 12;
        
        if ($nomor === 1) {
            $startMonth = 10;
            $endMonth = 12;
        } elseif ($nomor === 2) {
            $startYear = 2028;
            $startMonth = 1;
            $endMonth = 3;
        } elseif ($nomor === 3) {
            $startYear = 2028;
            $startMonth = 4;
            $endMonth = 7;
        }
        
        return [
            'tahun_ajaran_id' => TahunAjaran::factory(),
            'nama_gelombang' => "Gelombang {$nomor}",
            'nomor_gelombang' => $nomor,
            'tanggal_mulai' => "{$startYear}-" . str_pad($startMonth, 2, '0', STR_PAD_LEFT) . '-01',
            'tanggal_selesai' => "{$startYear}-" . str_pad($endMonth, 2, '0', STR_PAD_LEFT) . '-31',
            'status_buka' => false,
        ];
    }
}