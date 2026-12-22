<?php

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new zaposleni can register', function () {
    $response = $this->post('/register', [
        'ime' => 'Petar',
        'prezime' => 'Petrović',
        'username' => 'ppetrovic',
        'uloga' => 'apotekar',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});
