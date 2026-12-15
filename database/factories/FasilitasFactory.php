<?php

namespace Database\Factories;

use App\Models\Fasilitas;
use Illuminate\Database\Eloquent\Factories\Factory;

class FasilitasFactory extends Factory
{
    protected $model = Fasilitas::class;

    public function definition(): array
    {
        return [
            'nama_fasilitas' => $this->faker->randomElement(['Ruang Kelas A', 'Ruang Kelas B', 'Perpustakaan', 'Lapangan', 'Mushola', 'Kantin', 'Laboratorium', 'Ruang Guru']),
            'kondisi' => $this->faker->randomElement(['baik', 'rusak_ringan', 'rusak_berat']),
            'deskripsi' => $this->faker->paragraph(),
            'foto_path' => null,
        ];
    }
}