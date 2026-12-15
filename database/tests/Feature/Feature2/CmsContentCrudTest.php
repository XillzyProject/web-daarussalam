<?php

use App\Models\User;
use App\Models\BeritaAgenda;
use App\Models\Fasilitas;
use App\Models\Guru;
use App\Models\KurikulumMateri;
use App\Models\PrestasiSiswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->group('bb02');

function cmsPhoto(string $name = 'foto.png'): UploadedFile
{
    return UploadedFile::fake()->createWithContent($name, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='));
}

beforeEach(function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create(['peran' => 'admin']));
});

test('admin manages complete CMS entries', function ($resource, $model, $data, $image) {
    $url = '/admin/'.$resource;
    $title = array_key_first($data);
    $this->get($url.'/create')->assertOk()->assertSee('name="'.$title.'"', false);
    $this->post($url, $data + ($image ? [$image => cmsPhoto()] : []))->assertSessionHasNoErrors()->assertRedirect($url);
    $item = $model::sole();
    $this->assertDatabaseHas($item->getTable(), $data);
    $this->get($url)->assertOk()->assertSee($data[$title]);
    $edit = $url.'/'.$item->id;
    $this->get($edit.'/edit')->assertOk()->assertSee($data[$title]);
    $data[$title] .= ' Baru';
    $this->put($edit, $data)->assertRedirect($url);
    expect($item->fresh()->$title)->toBe($data[$title]);
    if ($image) {
        $disk = Storage::disk('public');
        $old = $item->{$image.'_path'};
        $disk->assertExists($old);
        $this->put($edit, $data + [$image => cmsPhoto()])->assertRedirect($url);
        $new = $item->fresh()->{$image.'_path'};
        $disk->assertMissing($old)->assertExists($new);
    }
    $this->delete($edit)->assertRedirect($url);
    $this->assertModelMissing($item);
    Storage::disk('public')->assertDirectoryEmpty('/');
})->with([
    ['kurikulum-materi', KurikulumMateri::class, ['judul' => 'Menari', 'kategori' => 'ekstrakurikuler', 'deskripsi' => 'Seni', 'jadwal_atau_usia' => 'Senin', 'urutan' => 2, 'is_active' => 0], null],
    ['guru', Guru::class, ['nama_lengkap' => 'Siti', 'jabatan' => 'Guru', 'pendidikan_terakhir' => 'S1', 'tugas_kelas' => 'A', 'urutan' => 1], 'foto'],
    ['fasilitas', Fasilitas::class, ['nama_fasilitas' => 'Lab', 'kondisi' => 'baik', 'deskripsi' => 'IPA'], 'foto'],
    ['berita-agenda', BeritaAgenda::class, ['judul' => 'Pembukaan', 'jenis' => 'agenda', 'ringkasan' => 'Acara', 'isi_konten' => 'Pendaftaran', 'tanggal_kegiatan' => '2026-05-01', 'is_published' => 1], 'gambar'],
    ['prestasi-siswa', PrestasiSiswa::class, ['nama_kegiatan' => 'Lomba', 'tingkat' => 'Kota', 'peringkat' => 'I', 'tahun' => 2026, 'nama_peraih' => 'Ani', 'deskripsi' => 'Seni'], 'foto'],
]);

test('news slugs increment and author is assigned by the server', function () {
    $data = ['jenis' => 'berita', 'judul' => 'Hari Guru', 'slug' => 'manual', 'user_id' => 999, 'is_published' => 1];
    foreach (['hari-guru', 'hari-guru-1', 'hari-guru-2'] as $slug) {
        $this->post('/admin/berita-agenda', $data)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('berita_agenda', ['slug' => $slug, 'user_id' => auth()->id()]);
    }
    $item = BeritaAgenda::whereSlug('hari-guru-2')->firstOrFail();
    $this->put('/admin/berita-agenda/'.$item->id, ['is_published' => 0, 'judul' => 'Hari Anak'] + $data)->assertSessionHasNoErrors();
    expect($item->refresh()->slug)->toBe('hari-anak')->and($item->is_published)->toBeFalse();
});

test('invalid uploads and curriculum categories are rejected before persistence', function () {
    foreach ([cmsPhoto()->size(2049), cmsPhoto('bad.gif'), UploadedFile::fake()->create('bad.jpg', 1, 'text/plain')] as $file) {
        $this->post('/admin/fasilitas', ['nama_fasilitas' => 'Lab', 'foto' => $file])->assertSessionHasErrors('foto');
    }
    $this->post('/admin/kurikulum-materi', ['kategori' => 'invalid', 'judul' => 'X'])->assertSessionHasErrors('kategori');
    expect(Fasilitas::count())->toBe(0);
    Storage::disk('public')->assertDirectoryEmpty('/');
});

test('a failed replacement keeps the original file and removes the upload', function () {
    $this->post('/admin/fasilitas', ['nama_fasilitas' => 'Lab', 'foto' => cmsPhoto()])->assertSessionHasNoErrors();
    $item = Fasilitas::sole();
    Fasilitas::updating(fn () => throw new RuntimeException('save failed'));
    $this->withoutExceptionHandling();
    expect(fn () => $this->put('/admin/fasilitas/'.$item->id, ['nama_fasilitas' => 'New', 'foto' => cmsPhoto()]))->toThrow(RuntimeException::class, 'save failed');
    expect(Storage::disk('public')->allFiles())->toBe([$item->foto_path]);
    expect($item->fresh()->nama_fasilitas)->toBe('Lab');
});
