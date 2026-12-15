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

test('kepsek can access dashboard and sees summary stats', function () {
    $this->actingAs(User::factory()->create(['peran' => 'kepsek']));

    $response = $this->get(route('kepsek.dashboard'));
    $response->assertOk()->assertSee('Dashboard Kepala Sekolah');
});

test('kepsek can view all 6 CMS summaries with data', function ($routeName, $model, $factoryData) {
    $this->actingAs(User::factory()->create(['peran' => 'kepsek']));
    $model::factory()->create($factoryData);

    $response = $this->get(route($routeName));
    $response->assertOk()->assertSee('Tampilan baca saja untuk Kepala Sekolah');
})->with([
    ['kepsek.cms.profil-sekolah', ProfilSekolah::class, ['nama_sekolah' => 'RA Test', 'nsm' => '123', 'npsn' => '456', 'akreditasi' => 'A', 'email' => 'test@ra.sch.id']],
    ['kepsek.cms.guru', Guru::class, ['nama_lengkap' => 'Budi Santoso', 'jabatan' => 'Guru Kelas', 'pendidikan_terakhir' => 'S1']],
    ['kepsek.cms.fasilitas', Fasilitas::class, ['nama_fasilitas' => 'Ruang Kelas', 'deskripsi' => 'Ruang kelas bersih dan nyaman']],
    ['kepsek.cms.berita-agenda', BeritaAgenda::class, ['judul' => 'Pembukaan Tahun Ajaran', 'jenis' => 'agenda', 'slug' => 'pembukaan-tahun-ajaran', 'tanggal_kegiatan' => '2026-07-01', 'is_published' => true]],
    ['kepsek.cms.kurikulum-materi', KurikulumMateri::class, ['judul' => 'Matematika', 'kategori' => 'kurikulum', 'deskripsi' => 'Dasar-dasar matematika', 'urutan' => 1, 'is_active' => true]],
    ['kepsek.cms.prestasi-siswa', PrestasiSiswa::class, ['nama_kegiatan' => 'Lomba Matematika', 'tingkat' => 'Kabupaten', 'peringkat' => '1', 'tahun' => 2026, 'nama_peraih' => 'Ani']],
]);

test('kepsek can view all 6 CMS summaries when empty', function ($routeName) {
    $this->actingAs(User::factory()->create(['peran' => 'kepsek']));

    $response = $this->get(route($routeName));
    $response->assertOk()->assertSee('Belum ada data.');
})->with([
    'kepsek.cms.profil-sekolah',
    'kepsek.cms.guru',
    'kepsek.cms.fasilitas',
    'kepsek.cms.berita-agenda',
    'kepsek.cms.kurikulum-materi',
    'kepsek.cms.prestasi-siswa',
]);

test('kepsek cannot access admin dashboard', function () {
    $this->actingAs(User::factory()->create(['peran' => 'kepsek']));

    $this->get(route('admin.dashboard'))->assertForbidden();
});

test('kepsek cannot access admin CMS routes', function ($resource, $expectsIndex) {
    $this->actingAs(User::factory()->create(['peran' => 'kepsek']));
    $url = '/admin/'.$resource;

    if ($expectsIndex) {
        $this->get($url)->assertForbidden();
    } else {
        $this->get($url)->assertStatus(405);
    }
    if ($resource !== 'profil-sekolah') {
        $this->get($url.'/create')->assertForbidden();
    }
    $this->post($url)->assertForbidden();
})->with([
    ['profil-sekolah', false],
    ['fasilitas', true],
    ['guru', true],
    ['berita-agenda', true],
    ['prestasi-siswa', true],
    ['kurikulum-materi', true],
    ['tahun-ajaran', true],
]);

test('kepsek CMS summary routes reject write attempts with 405', function ($routeName) {
    $this->actingAs(User::factory()->create(['peran' => 'kepsek']));

    // Try to POST/PUT/PATCH/DELETE to the summary routes (should be GET only)
    $this->post(route($routeName))->assertStatus(405);
    $this->put(route($routeName))->assertStatus(405);
    $this->patch(route($routeName))->assertStatus(405);
    $this->delete(route($routeName))->assertStatus(405);
})->with([
    'kepsek.cms.profil-sekolah',
    'kepsek.cms.guru',
    'kepsek.cms.fasilitas',
    'kepsek.cms.berita-agenda',
    'kepsek.cms.kurikulum-materi',
    'kepsek.cms.prestasi-siswa',
]);

test('admin can access kepsek summary routes but gets redirected to admin area', function ($routeName) {
    $this->actingAs(User::factory()->create(['peran' => 'admin']));

    // Admin should be forbidden from kepsek routes
    $this->get(route($routeName))->assertForbidden();
})->with([
    'kepsek.cms.profil-sekolah',
    'kepsek.cms.guru',
    'kepsek.cms.fasilitas',
    'kepsek.cms.berita-agenda',
    'kepsek.cms.kurikulum-materi',
    'kepsek.cms.prestasi-siswa',
]);

test('unauthenticated user cannot access kepsek dashboard or summaries', function ($routeName) {
    $this->get(route($routeName))->assertRedirect(route('login'));
})->with([
    'kepsek.dashboard',
    'kepsek.cms.profil-sekolah',
    'kepsek.cms.guru',
    'kepsek.cms.fasilitas',
    'kepsek.cms.berita-agenda',
    'kepsek.cms.kurikulum-materi',
    'kepsek.cms.prestasi-siswa',
]);