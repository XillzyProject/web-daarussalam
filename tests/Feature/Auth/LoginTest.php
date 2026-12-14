<?php

use App\Models\User;

test('admin login redirects to admin.dashboard', function () {
    $user = User::factory()->create([
        'email' => 'admin@test.com',
        'password' => bcrypt('password123'),
        'peran' => 'admin',
    ]);

    $response = $this->post('/login', [
        'email' => 'admin@test.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticatedAs($user);
})->group('us4', 'auth');

test('kepsek login redirects to kepsek.dashboard', function () {
    $user = User::factory()->create([
        'email' => 'kepsek@test.com',
        'password' => bcrypt('password123'),
        'peran' => 'kepsek',
    ]);

    $response = $this->post('/login', [
        'email' => 'kepsek@test.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect(route('kepsek.dashboard'));
    $this->assertAuthenticatedAs($user);
})->group('us4', 'auth');

test('login fails with invalid credentials', function () {
    User::factory()->create([
        'email' => 'admin@test.com',
        'password' => bcrypt('password123'),
        'peran' => 'admin',
    ]);

    $response = $this->post('/login', [
        'email' => 'admin@test.com',
        'password' => 'wrongpassword',
    ]);

    $response->assertRedirect('/login');
    $this->assertGuest();
})->group('us4', 'auth');

test('login validates required fields', function () {
    $response = $this->post('/login', [
        'email' => '',
        'password' => '',
    ]);

    $response->assertSessionHasErrors(['email', 'password']);
})->group('us4', 'auth');