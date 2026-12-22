<?php

namespace Tests\Feature;

use App\Models\Zaposleni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AuthTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function login_page_is_accessible(): void
    {
        $this->get(route('login'))->assertOk()->assertViewIs('auth.login');
    }

    #[Test]
    public function zaposleni_can_login_and_logout(): void
    {
        Zaposleni::factory()->create([
            'username' => 'mpetrovic',
            'password' => Hash::make('password'),
            'uloga' => 'magistar_farmacije',
        ]);

        $this->post(route('login.attempt'), [
            'username' => 'mpetrovic',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->get(route('dashboard'))->assertOk();

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    #[Test]
    public function invalid_credentials_fail_login(): void
    {
        Zaposleni::factory()->create([
            'username' => 'jjovanovic',
            'password' => Hash::make('password'),
            'uloga' => 'apotekar',
        ]);

        $this->post(route('login.attempt'), [
            'username' => 'jjovanovic',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();
    }
}
