<?php

use App\Models\Zaposleni;
use Illuminate\Support\Facades\Hash;

test('confirm password screen can be rendered', function () {
    $user = Zaposleni::factory()->create();

    $response = $this->actingAs($user)->get('/confirm-password');

    $response->assertStatus(200);
});

test('password can be confirmed', function () {
    $user = Zaposleni::factory()->create([
        'password' => Hash::make('password'),
    ]);

    $response = $this->actingAs($user)->post('/confirm-password', [
        'password' => 'password',
    ]);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();
});

test('password is not confirmed with invalid password', function () {
    $user = Zaposleni::factory()->create([
        'password' => Hash::make('password'),
    ]);

    $response = $this->actingAs($user)->post('/confirm-password', [
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrors();
});
