<?php

namespace Tests\Feature;

use App\Models\Zaposleni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ProfileTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function profile_page_is_displayed(): void
    {
        $user = Zaposleni::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    #[Test]
    public function profile_information_can_be_updated(): void
    {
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
    }

    #[Test]
    public function zaposleni_can_delete_their_account(): void
    {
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
    }
}
