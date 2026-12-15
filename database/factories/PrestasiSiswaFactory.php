<?php

namespace Database\Factories;

use App\Models\PrestasiSiswa;
use Illuminate\Database\Eloquent\Factories\Factory;

class PrestasiSiswaFactory extends Factory
{
    protected $model = PrestasiSiswa::class;

    public function definition(): array
    {
        return [
            'nama_kegiatan' => $this->faker->randomElement(['Lomba Matematika', 'Lomba Bahasa', 'Lomba Seni', 'Olimpiade Sains', 'Prestasi Olahraga']),
            'tingkat' => $this->faker->randomElement(['Sekolah', 'Kecamatan', 'Kabupaten', 'Provinsi', 'Nasional']),
            'peringkat' => $this->faker->randomElement(['1', '2', '3', 'Harapan 1', 'Harapan 2']),
            'tahun' => $this->faker->numberBetween(2020, 2026),
            'nama_peraih' => $this->faker->name(),
            'deskripsi' => $this->faker->paragraph(),
            'foto_path' => null,
        ];
    }
}