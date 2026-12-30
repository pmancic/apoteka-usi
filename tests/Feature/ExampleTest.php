<?php

namespace Tests\Feature;

use App\Models\Zaposleni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ExampleTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function guest_is_redirected_to_login_from_home_page(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    #[Test]
    public function authenticated_user_sees_dashboard(): void
    {
        $user = Zaposleni::factory()->create(['uloga' => 'magistar_farmacije']);

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
    }
}
