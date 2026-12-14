<?php

test('unauthenticated access to admin routes redirects to login', function () {
    $response = $this->get('/admin/dashboard');

    $response->assertRedirect('/login');
})->group('us4', 'auth');

test('unauthenticated access to kepsek routes redirects to login', function () {
    $response = $this->get('/kepsek/dashboard');

    $response->assertRedirect('/login');
})->group('us4', 'auth');

test('guest can access login page', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
})->group('us4', 'auth');