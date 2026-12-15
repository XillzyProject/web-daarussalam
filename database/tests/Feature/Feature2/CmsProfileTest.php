<?php

use App\Models\ProfilSekolah;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->group('bb02');

beforeEach(function () {
    $this->actingAs(User::factory()->create(['peran' => 'admin']));
    $this->profile = ProfilSekolah::getProfil();
    $this->fields = ['nama_sekolah' => 'RA Baru', 'nsm' => '001', 'npsn' => '002', 'akreditasi' => 'A', 'alamat' => 'Bogor', 'visi' => 'Visi', 'misi' => 'Misi', 'sejarah' => 'Sejarah', 'no_telepon' => '021', 'email' => 'tu@example.com', 'jam_operasional' => '07-12'];
});

test('only the existing school profile can be edited', function () {
    $form = $this->get('/admin/profil-sekolah/edit')->assertOk()->assertSee($this->profile->nama_sekolah);
    foreach (array_keys($this->fields) as $name) {
        $form->assertSee('name="'.$name.'"', false);
    }
    $this->post('/admin/profil-sekolah', $this->fields)->assertForbidden();
    $this->delete('/admin/profil-sekolah')->assertForbidden();
    $this->put('/admin/profil-sekolah', ['email' => 'invalid'] + $this->fields)->assertSessionHasErrors('email');
    $this->put('/admin/profil-sekolah', $this->fields + ['id' => 999])->assertRedirect('/admin/profil-sekolah/edit');
    $this->assertDatabaseCount('profil_sekolah', 1);
    $this->assertDatabaseHas('profil_sekolah', $this->fields + ['id' => $this->profile->id]);
});

test('missing or ambiguous profiles cannot be silently created or overwritten', function () {
    $duplicate = $this->profile->replicate();
    $duplicate->save();
    $this->get('/admin/profil-sekolah/edit')->assertStatus(409);
    $this->put('/admin/profil-sekolah', $this->fields)->assertStatus(409);
    $this->assertDatabaseMissing('profil_sekolah', $this->fields);
    ProfilSekolah::query()->delete();
    $this->get('/admin/profil-sekolah/edit')->assertNotFound();
    $this->put('/admin/profil-sekolah', $this->fields)->assertNotFound();
    $this->assertDatabaseCount('profil_sekolah', 0);
});
