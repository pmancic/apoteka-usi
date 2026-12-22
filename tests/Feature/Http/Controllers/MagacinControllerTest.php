<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Magacin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\MagacinController
 */
final class MagacinControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function index_displays_view(): void
    {
        $magacins = Magacin::factory()->count(3)->create();

        $response = $this->get(route('magacins.index'));

        $response->assertOk();
        $response->assertViewIs('magacin.index');
        $response->assertViewHas('magacins', $magacins);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $magacin = Magacin::factory()->create();

        $response = $this->get(route('magacins.show', $magacin));

        $response->assertOk();
        $response->assertViewIs('magacin.show');
        $response->assertViewHas('magacin', $magacin);
    }
}
