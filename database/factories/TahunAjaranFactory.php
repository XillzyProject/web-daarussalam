<?php

namespace Database\Factories;

use App\Models\TahunAjaran;
use Illuminate\Database\Eloquent\Factories\Factory;

class TahunAjaranFactory extends Factory
{
    protected $model = TahunAjaran::class;

    public function definition(): array
    {
        static $year = 2027;
        $start = $year++;
        $end = $year;
        
        return [
            'nama_tahun' => "{$start}/{$end}",
            'kuota_kelas_a' => 25,
            'kuota_kelas_b' => 55,
            'total_biaya' => 1300000,
            'is_active' => false,
        ];
    }
}