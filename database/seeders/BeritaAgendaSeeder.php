<?php

namespace Database\Seeders;

use App\Models\BeritaAgenda;
use Illuminate\Database\Seeder;

class BeritaAgendaSeeder extends Seeder
{
    public function run(): void
    {
        // TODO: 11 Deferred Agenda/Berita - awaiting school-provided data
        // When school provides data, uncomment and fill in:
        // BeritaAgenda::updateOrCreate(
        //     ['slug' => '...'],
        //     [
        //         'user_id' => 1, // admin user
        //         'jenis' => 'berita', // or 'agenda'
        //         'judul' => '...',
        //         'ringkasan' => '...',
        //         'isi_konten' => '...',
        //         'tanggal_kegiatan' => '2027-...',
        //         'gambar_path' => null,
        //         'is_published' => true,
        //     ]
        // );
    }
}