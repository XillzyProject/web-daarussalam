<?php

namespace Database\Factories;

use App\Models\OrangTuaSiswa;
use App\Models\PendaftaranSiswa;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrangTuaSiswaFactory extends Factory
{
    protected $model = OrangTuaSiswa::class;

    public function definition(): array
    {
        return [
            'pendaftaran_id' => PendaftaranSiswa::factory(),
            'no_kk' => $this->faker->unique()->numerify('################'),
            'nama_ayah' => $this->faker->name(),
            'nik_ayah' => $this->faker->unique()->numerify('################'),
            'pekerjaan_ayah' => $this->faker->jobTitle(),
            'penghasilan_ayah' => $this->faker->randomElement(['< 1jt', '1-3jt', '3-5jt', '5-10jt', '> 10jt']),
            'nama_ibu' => $this->faker->name(),
            'nik_ibu' => $this->faker->unique()->numerify('################'),
            'pekerjaan_ibu' => $this->faker->jobTitle(),
            'penghasilan_ibu' => $this->faker->randomElement(['< 1jt', '1-3jt', '3-5jt', '5-10jt', '> 10jt', 'Tidak bekerja']),
            'no_hp_wa' => '08' . $this->faker->numerify('##########'),
        ];
    }
}