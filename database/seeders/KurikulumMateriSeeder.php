<?php

namespace Database\Seeders;

use App\Models\KurikulumMateri;
use Illuminate\Database\Seeder;

class KurikulumMateriSeeder extends Seeder
{
    public function run(): void
    {
        // 4 Ekstrakurikuler (Immediate)
        $ekstrakurikuler = [
            [
                'kategori' => 'ekstrakurikuler',
                'judul' => 'Drumband',
                'deskripsi' => 'Latihan drumband untuk mengembangkan bakat musik dan kerja sama tim',
                'jadwal_atau_usia' => 'Sabtu 08:00-10:00',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'kategori' => 'ekstrakurikuler',
                'judul' => 'Mewarnai',
                'deskripsi' => 'Kegiatan mewarnai untuk mengembangkan kreativitas dan motorik halus',
                'jadwal_atau_usia' => 'Rabu 09:00-10:00',
                'urutan' => 2,
                'is_active' => true,
            ],
            [
                'kategori' => 'ekstrakurikuler',
                'judul' => 'Tahfidz',
                'deskripsi' => 'Menghafal juz 30 Al-Qur\'an dengan tajwid yang baik',
                'jadwal_atau_usia' => 'Senin-Jumat 07:00-07:30',
                'urutan' => 3,
                'is_active' => true,
            ],
            [
                'kategori' => 'ekstrakurikuler',
                'judul' => 'Menari',
                'deskripsi' => 'Tari tradisional dan kreasi untuk mengembangkan ekspresi dan kepercayaan diri',
                'jadwal_atau_usia' => 'Kamis 09:00-10:00',
                'urutan' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($ekstrakurikuler as $data) {
            KurikulumMateri::updateOrCreate(
                ['judul' => $data['judul'], 'kategori' => 'ekstrakurikuler'],
                $data
            );
        }
    }
}