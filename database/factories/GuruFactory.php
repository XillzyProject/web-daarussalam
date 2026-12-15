<?php

namespace Database\Factories;

use App\Models\Guru;
use Illuminate\Database\Eloquent\Factories\Factory;

class GuruFactory extends Factory
{
    protected $model = Guru::class;

    public function definition(): array
    {
        return [
            'nama_lengkap' => $this->faker->name(),
            'jabatan' => $this->faker->randomElement(['Kepala Sekolah', 'Guru Kelas A', 'Guru Kelas B', 'Guru Agama', 'Staff TU']),
            'pendidikan_terakhir' => $this->faker->randomElement(['S1', 'S2', 'D3', 'D4']),
            'tugas_kelas' => $this->faker->randomElement(['A', 'B', null]),
            'foto_path' => null,
            'urutan' => $this->faker->numberBetween(1, 100),
        ];
    }
}