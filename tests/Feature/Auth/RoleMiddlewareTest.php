<?php

use App\Models\User;

test('admin accessing kepsek route returns 403', function () {
    $admin = User::factory()->create([
        'email' => 'admin@test.com',
        'password' => bcrypt('password123'),
        'peran' => 'admin',
    ]);

    $this->actingAs($admin);

    $response = $this->get('/kepsek/dashboard');

    $response->assertStatus(403);
})->group('us4', 'auth');

test('kepsek accessing admin route returns 403', function () {
    $kepsek = User::factory()->create([
        'email' => 'kepsek@test.com',
        'password' => bcrypt('password123'),
        'peran' => 'kepsek',
    ]);

    $this->actingAs($kepsek);

    $response = $this->get('/admin/dashboard');

    $response->assertStatus(403);
})->group('us4', 'auth');