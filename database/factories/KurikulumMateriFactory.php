<?php

namespace Database\Factories;

use App\Models\KurikulumMateri;
use Illuminate\Database\Eloquent\Factories\Factory;

class KurikulumMateriFactory extends Factory
{
    protected $model = KurikulumMateri::class;

    public function definition(): array
    {
        static $urutan = 0;
        $urutan++;

        return [
            'kategori' => $this->faker->randomElement(['kurikulum', 'program_harian', 'ekstrakurikuler']),
            'judul' => $this->faker->sentence(3),
            'deskripsi' => $this->faker->paragraph(3),
            'jadwal_atau_usia' => $this->faker->randomElement(['Senin-Jumat 07:00-10:00', '4-5 tahun', '5-6 tahun', 'Sabtu 08:00-10:00']),
            'urutan' => $urutan,
            'is_active' => $this->faker->boolean(90),
        ];
    }
}