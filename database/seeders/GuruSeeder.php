<?php

namespace Database\Seeders;

use App\Models\Guru;
use Illuminate\Database\Seeder;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        // 3 Core Staff (Immediate)
        Guru::updateOrCreate(
            ['nama_lengkap' => 'H. Jundan Jamal'],
            [
                'jabatan' => 'Ketua Yayasan',
                'pendidikan_terakhir' => 'S2',
                'tugas_kelas' => 'manajemen',
                'urutan' => 1,
                'foto_path' => null,
            ]
        );

        Guru::updateOrCreate(
            ['nama_lengkap' => 'Ibu Nurasiah'],
            [
                'jabatan' => 'Kepala Sekolah',
                'pendidikan_terakhir' => 'S1',
                'tugas_kelas' => 'manajemen',
                'urutan' => 2,
                'foto_path' => null,
            ]
        );

        Guru::updateOrCreate(
            ['nama_lengkap' => 'Ning Hajriawati'],
            [
                'jabatan' => 'Operator TU',
                'pendidikan_terakhir' => 'D3',
                'tugas_kelas' => 'administrasi',
                'urutan' => 3,
                'foto_path' => null,
            ]
        );

        // TODO: 9 Deferred Educators - awaiting school-provided data
        // Guru::updateOrCreate(['nama_lengkap' => '...'], [...]);
        // Guru::updateOrCreate(['nama_lengkap' => '...'], [...]);
        // Guru::updateOrCreate(['nama_lengkap' => '...'], [...]);
        // Guru::updateOrCreate(['nama_lengkap' => '...'], [...]);
        // Guru::updateOrCreate(['nama_lengkap' => '...'], [...]);
        // Guru::updateOrCreate(['nama_lengkap' => '...'], [...]);
        // Guru::updateOrCreate(['nama_lengkap' => '...'], [...]);
        // Guru::updateOrCreate(['nama_lengkap' => '...'], [...]);
        // Guru::updateOrCreate(['nama_lengkap' => '...'], [...]);
    }
}