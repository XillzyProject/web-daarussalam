<?php

use App\Models\User;

test('logout destroys session and redirects to login', function () {
    $user = User::factory()->create([
        'email' => 'admin@test.com',
        'password' => bcrypt('password123'),
        'peran' => 'admin',
    ]);

    $this->actingAs($user);

    $response = $this->post('/logout');

    $response->assertRedirect('/login');
    $this->assertGuest();
})->group('us4', 'auth');