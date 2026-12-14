<?php

namespace Database\Factories;

use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use App\Models\GelombangPpdb;
use Illuminate\Database\Eloquent\Factories\Factory;

class PendaftaranSiswaFactory extends Factory
{
    protected $model = PendaftaranSiswa::class;

    public function definition(): array
    {
        static $counter = 0;
        $counter++;
        
        // Ensure related records exist
        $tahunAjaran = TahunAjaran::first() ?? TahunAjaran::factory()->create([
            'nama_tahun' => '2027/2028',
            'is_active' => true,
        ]);
        
        $gelombang = GelombangPpdb::first() ?? GelombangPpdb::factory()->create([
            'tahun_ajaran_id' => $tahunAjaran->id,
            'nama_gelombang' => 'Gelombang 1',
            'nomor_gelombang' => 1,
            'tanggal_mulai' => '2027-10-01',
            'tanggal_selesai' => '2027-12-31',
        ]);
        
        return [
            'no_pendaftaran' => 'PP-' . date('Y') . '-' . str_pad($counter, 4, '0', STR_PAD_LEFT),
            'tahun_ajaran_id' => $tahunAjaran->id,
            'gelombang_id' => $gelombang->id,
            'jalur_daftar' => 'online',
            'kelompok_belajar' => 'A',
            'ukuran_seragam' => 'M',
            'nama_lengkap' => $this->faker->name(),
            'nama_panggilan' => $this->faker->firstName(),
            'nik_anak' => $this->faker->unique()->numerify('################'),
            'no_akta_lahir' => $this->faker->optional()->numerify('AKTA-#######'),
            'tempat_lahir' => $this->faker->city(),
            'tanggal_lahir' => $this->faker->dateTimeBetween('-7 years', '-4 years')->format('Y-m-d'),
            'jenis_kelamin' => $this->faker->randomElement(['L', 'P']),
            'anak_ke' => $this->faker->numberBetween(1, 5),
            'jumlah_saudara' => $this->faker->numberBetween(0, 4),
            'alamat_lengkap' => $this->faker->address(),
            'status_berkas' => 'belum_dicek',
            'catatan_kekurangan' => null,
            'status_pendaftaran' => 'menunggu_verifikasi',
            'verified_by' => null,
            'approved_by' => null,
            'is_active' => 1,
        ];
    }
}