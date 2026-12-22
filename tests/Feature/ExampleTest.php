<?php

use App\Models\Zaposleni;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest is redirected to login from home page', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('login'));
});

test('authenticated user sees dashboard', function () {
    $user = Zaposleni::factory()->create(['uloga' => 'magistar_farmacije']);

    $response = $this->actingAs($user)->get('/');

    $response->assertOk();
});
