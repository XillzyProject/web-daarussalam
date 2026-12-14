<?php

namespace Database\Seeders;

use App\Models\GelombangPpdb;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class GelombangPpdbSeeder extends Seeder
{
    public function run(): void
    {
        $tahunAjaran = TahunAjaran::where('nama_tahun', '2027/2028')->first();
        
        if (!$tahunAjaran) {
            $this->command?->warn('Tahun Ajaran 2027/2028 not found. Run TahunAjaranSeeder first.');
            return;
        }

        $gelombang = [
            [
                'tahun_ajaran_id' => $tahunAjaran->id,
                'nama_gelombang' => 'Gelombang 1',
                'nomor_gelombang' => 1,
                'tanggal_mulai' => '2027-10-01',
                'tanggal_selesai' => '2027-12-31',
                'status_buka' => false,
            ],
            [
                'tahun_ajaran_id' => $tahunAjaran->id,
                'nama_gelombang' => 'Gelombang 2',
                'nomor_gelombang' => 2,
                'tanggal_mulai' => '2028-01-01',
                'tanggal_selesai' => '2028-03-31',
                'status_buka' => false,
            ],
            [
                'tahun_ajaran_id' => $tahunAjaran->id,
                'nama_gelombang' => 'Gelombang 3',
                'nomor_gelombang' => 3,
                'tanggal_mulai' => '2028-04-01',
                'tanggal_selesai' => '2028-07-31',
                'status_buka' => false,
            ],
        ];

        foreach ($gelombang as $data) {
            GelombangPpdb::updateOrCreate(
                ['tahun_ajaran_id' => $tahunAjaran->id, 'nomor_gelombang' => $data['nomor_gelombang']],
                $data
            );
        }
    }
}