<?php

namespace Database\Factories;

use App\Models\PembayaranPpdb;
use App\Models\PendaftaranSiswa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PembayaranPpdbFactory extends Factory
{
    protected $model = PembayaranPpdb::class;

    public function definition(): array
    {
        static $tahapCounter = 0;
        $tahapCounter++;
        if ($tahapCounter > 3) $tahapCounter = 1;

        return [
            'pendaftaran_id' => PendaftaranSiswa::factory(),
            'user_id' => User::factory(),
            'kategori_pembayaran' => $this->faker->randomElement(['pembayaran_1', 'cicilan_2', 'pelunasan']),
            'tahap_ke' => $tahapCounter,
            'nominal' => $this->faker->numberBetween(500000, 1300000),
            'metode_bayar' => $this->faker->randomElement(['tunai', 'transfer']),
            'tanggal_bayar' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'catatan' => $this->faker->optional()->sentence(),
        ];
    }
}