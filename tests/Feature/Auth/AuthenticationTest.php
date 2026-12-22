<?php

use App\Models\Zaposleni;
use Illuminate\Support\Facades\Hash;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});

test('zaposleni can authenticate using the login screen', function () {
    $zaposleni = Zaposleni::factory()->create([
        'username' => 'testuser',
        'password' => Hash::make('password'),
    ]);

    $response = $this->post('/login', [
        'username' => $zaposleni->username,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('zaposleni can not authenticate with invalid password', function () {
    $zaposleni = Zaposleni::factory()->create([
        'username' => 'testuser',
        'password' => Hash::make('password'),
    ]);

    $this->post('/login', [
        'username' => $zaposleni->username,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('zaposleni can logout', function () {
    $zaposleni = Zaposleni::factory()->create();

    $response = $this->actingAs($zaposleni)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});
