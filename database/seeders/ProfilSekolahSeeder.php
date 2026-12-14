<?php

namespace Database\Seeders;

use App\Models\ProfilSekolah;
use Illuminate\Database\Seeder;

class ProfilSekolahSeeder extends Seeder
{
    public function run(): void
    {
        ProfilSekolah::updateOrCreate(
            ['nsm' => '101232010146'],
            [
                'nama_sekolah' => 'RA Daarussalam',
                'npsn' => '69733124',
                'akreditasi' => 'B',
                'alamat' => 'Jl. Raya Bojonggede No. 45, Kel. Bojonggede, Kec. Bojonggede, Kab. Bogor, Jawa Barat 16921',
                'visi' => 'Menjadi RA unggul dalam imtaq, iptek, dan budaya lingkungan.',
                'misi' => '1. Menanamkan nilai-nilai agama Islam dari dini. 2. Mengembangkan potensi anak melalui pendekatan bermain dan eksplorasi. 3. Menciptakan lingkungan sekolah yang sehat, aman, dan nyaman.',
                'sejarah' => 'RA Daarussalam didirikan pada tahun 2010 di bawah naungan Yayasan Daarussalam.',
                'no_telepon' => '021-89812345',
                'email' => 'radaarussalam@bogor.go.id',
                'jam_operasional' => 'Senin-Jumat 07:00-12:00',
            ]
        );
    }
}