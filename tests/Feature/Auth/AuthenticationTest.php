<?php

namespace Tests\Feature\Auth;

use App\Models\Zaposleni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    #[Test]
    public function zaposleni_can_authenticate_using_the_login_screen(): void
    {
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
    }

    #[Test]
    public function zaposleni_can_not_authenticate_with_invalid_password(): void
    {
        $zaposleni = Zaposleni::factory()->create([
            'username' => 'testuser',
            'password' => Hash::make('password'),
        ]);

        $this->post('/login', [
            'username' => $zaposleni->username,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    #[Test]
    public function zaposleni_can_logout(): void
    {
        $zaposleni = Zaposleni::factory()->create();

        $response = $this->actingAs($zaposleni)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
