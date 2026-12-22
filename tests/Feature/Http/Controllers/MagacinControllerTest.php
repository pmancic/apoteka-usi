<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Magacin;
use App\Models\Zaposleni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class MagacinControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function index_displays_view(): void
    {
        $user = Zaposleni::factory()->create(['uloga' => 'magacioner']);
        Magacin::factory()->count(3)->create();

        $this->actingAs($user)->get(route('magacins.index'))
            ->assertOk()
            ->assertViewIs('magacin.index');
    }

    #[Test]
    public function show_displays_view(): void
    {
        $user = Zaposleni::factory()->create(['uloga' => 'magacioner']);
        $magacin = Magacin::factory()->create();

        $this->actingAs($user)->get(route('magacins.show', $magacin))
            ->assertOk()
            ->assertViewIs('magacin.show');
    }
}
