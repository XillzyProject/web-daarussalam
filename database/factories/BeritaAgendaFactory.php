<?php

namespace Database\Factories;

use App\Models\BeritaAgenda;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BeritaAgendaFactory extends Factory
{
    protected $model = BeritaAgenda::class;

    public function definition(): array
    {
        $jenis = $this->faker->randomElement(['berita', 'agenda']);
        $judul = $this->faker->sentence(3);
        
        return [
            'user_id' => User::factory(),
            'jenis' => $jenis,
            'judul' => $judul,
            'slug' => \Illuminate\Support\Str::slug($judul) . '-' . $this->faker->unique()->numberBetween(1000, 9999),
            'ringkasan' => $this->faker->paragraph(2),
            'isi_konten' => $this->faker->paragraphs(5, true),
            'tanggal_kegiatan' => $this->faker->optional(0.7)->dateTimeBetween('now', '+3 months'),
            'gambar_path' => null,
            'is_published' => $this->faker->boolean(80),
        ];
    }
}