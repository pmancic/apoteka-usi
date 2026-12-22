<?php

use App\Models\Zaposleni;
use Illuminate\Support\Facades\Hash;

test('profile page is displayed', function () {
    $user = Zaposleni::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk();
});

test('profile information can be updated', function () {
    $user = Zaposleni::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'ime' => 'Novo',
            'prezime' => 'Ime',
            'username' => 'novoime',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    $this->assertSame('Novo', $user->ime);
    $this->assertSame('Ime', $user->prezime);
    $this->assertSame('novoime', $user->username);
});

test('zaposleni can delete their account', function () {
    $user = Zaposleni::factory()->create([
        'password' => Hash::make('password'),
    ]);

    $response = $this
        ->actingAs($user)
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});
