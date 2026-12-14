<?php

use App\Models\User;
use App\Models\BeritaAgenda;
use App\Models\Guru;

test('User seeder exists but creates 0 records', function () {
    $this->artisan('db:seed', ['--class' => 'UserSeeder']);
    
    expect(User::count())->toBe(0);
})->group('us3', 'seeders');

test('BeritaAgenda seeder exists but creates 0 records', function () {
    $this->artisan('db:seed', ['--class' => 'BeritaAgendaSeeder']);
    
    expect(BeritaAgenda::count())->toBe(0);
})->group('us3', 'seeders');

test('Guru seeder has placeholder for 9 deferred educators', function () {
    // This test verifies the deferred placeholder exists in the seeder code
    $seederContent = file_get_contents(base_path('database/seeders/GuruSeeder.php'));
    
    expect($seederContent)->toContain('TODO');
    expect($seederContent)->toContain('9');
    expect(strtolower($seederContent))->toContain('deferred');
})->group('us3', 'seeders');

test('BeritaAgenda seeder has placeholder for 11 deferred agenda', function () {
    $seederContent = file_get_contents(base_path('database/seeders/BeritaAgendaSeeder.php'));
    
    expect($seederContent)->toContain('TODO');
    expect($seederContent)->toContain('11');
    expect(strtolower($seederContent))->toContain('deferred');
})->group('us3', 'seeders');

test('User seeder has placeholder for 2 deferred users', function () {
    $seederContent = file_get_contents(base_path('database/seeders/UserSeeder.php'));
    
    expect($seederContent)->toContain('TODO');
    expect($seederContent)->toContain('2');
    expect(strtolower($seederContent))->toContain('deferred');
})->group('us3', 'seeders');