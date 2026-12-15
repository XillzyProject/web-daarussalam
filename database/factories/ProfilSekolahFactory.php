<?php

namespace Database\Factories;

use App\Models\ProfilSekolah;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProfilSekolahFactory extends Factory
{
    protected $model = ProfilSekolah::class;

    public function definition(): array
    {
        return [
            'nama_sekolah' => 'RA Daarussalam',
            'nsm' => $this->faker->unique()->numerify('########'),
            'npsn' => $this->faker->unique()->numerify('########'),
            'akreditasi' => $this->faker->randomElement(['A', 'B', 'C', '-']),
            'alamat' => $this->faker->address(),
            'visi' => $this->faker->paragraph(),
            'misi' => $this->faker->paragraph(),
            'sejarah' => $this->faker->paragraph(),
            'no_telepon' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'jam_operasional' => '07:00-13:00',
        ];
    }
}