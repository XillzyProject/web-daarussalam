<?php

use App\Models\BeritaAgenda;
use App\Models\Fasilitas;
use App\Models\Guru;
use App\Models\KurikulumMateri;
use App\Models\PrestasiSiswa;
use App\Models\ProfilSekolah;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->group('bb02');

test('kepsek cannot open CMS forms or submit changes', function ($resource) {
    $this->actingAs(User::factory()->create(['peran' => 'kepsek']));
    $url = '/admin/'.$resource;
    $item = match ($resource) {
        'profil-sekolah' => ProfilSekolah::getProfil(),
        'guru' => Guru::create(['nama_lengkap' => 'Siti', 'jabatan' => 'Guru']),
        'fasilitas' => Fasilitas::create(['nama_fasilitas' => 'Lab']),
        'berita-agenda' => BeritaAgenda::create(['judul' => 'Hari Guru', 'slug' => 'hari-guru', 'jenis' => 'berita']),
        'kurikulum-materi' => KurikulumMateri::create(['judul' => 'Seni', 'kategori' => 'kurikulum']),
        'prestasi-siswa' => PrestasiSiswa::create(['nama_kegiatan' => 'Lomba', 'tingkat' => 'Kota', 'peringkat' => 'I', 'tahun' => 2026, 'nama_peraih' => 'Ani']),
    };
    if ($resource !== 'profil-sekolah') {
        $this->get($url.'/create')->assertForbidden();
    }
    $this->post($url)->assertForbidden();
    $target = $resource === 'profil-sekolah' ? $url : $url.'/'.$item->id;
    $this->get($target.'/edit')->assertForbidden();
    $this->put($target)->assertForbidden();
    $this->delete($target)->assertForbidden();
    $this->assertModelExists($item);
})->with(['profil-sekolah', 'fasilitas', 'guru', 'berita-agenda', 'prestasi-siswa', 'kurikulum-materi']);
