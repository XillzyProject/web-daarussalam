<?php

use App\Models\GelombangPpdb;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->group('bb05', 'bb13');

beforeEach(function () {
    RateLimiter::clear('public:127.0.0.1');
});

test('shared public limiter counts the three throttled routes as one bucket', function () {
    TahunAjaran::factory()->create(['is_active' => true, 'nama_tahun' => '2027/2028']);

    // 15 cek-status + 15 token = 30 hits across two different routes
    for ($i = 0; $i < 15; $i++) {
        $this->post('/cek-status', ['nik_anak' => '1111111111111111', 'no_hp_wa_last4' => '0000']);
        $this->get('/cek-status/token/PPDB-2099-99999');
    }

    // 31st request is rejected with the shared message, whichever route it hits
    $this->post('/cek-status', ['nik_anak' => '1111111111111111', 'no_hp_wa_last4' => '0000'])
        ->assertStatus(429)
        ->assertSee('Terlalu banyak permintaan. Silakan coba lagi nanti.');
});

test('rate limit is applied per IP', function () {
    $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.9']);
    for ($i = 0; $i < 31; $i++) {
        $this->post('/cek-status', ['nik_anak' => '1111111111111111', 'no_hp_wa_last4' => '0000']);
    }
    $this->post('/cek-status', ['nik_anak' => '1111111111111111', 'no_hp_wa_last4' => '0000'])
        ->assertStatus(429);

    // A second IP is not throttled: it reaches the controller (302 = not-found redirect)
    $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.10'])
        ->post('/cek-status', ['nik_anak' => '1111111111111111', 'no_hp_wa_last4' => '0000'])
        ->assertStatus(302);
});
