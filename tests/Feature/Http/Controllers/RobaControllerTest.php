<?php

namespace Tests\Feature\Http\Controllers;

use App\Http\Controllers\RobaController;
use App\Http\Requests\RobaStoreRequest;
use App\Models\Roba;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see RobaController
 */
final class RobaControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $robas = Roba::factory()->count(3)->create();

        $response = $this->get(route('robas.index'));

        $response->assertOk();
        $response->assertViewIs('roba.index');
        $response->assertViewHas('robas', $robas);
    }

    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('robas.create'));

        $response->assertOk();
        $response->assertViewIs('roba.create');
    }

    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            RobaController::class,
            'store',
            RobaStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $sifra = fake()->word();
        $naziv = fake()->word();

        $response = $this->post(route('robas.store'), [
            'sifra' => $sifra,
            'naziv' => $naziv,
        ]);

        $robas = Roba::query()
            ->where('sifra', $sifra)
            ->where('naziv', $naziv)
            ->get();
        $this->assertCount(1, $robas);
        $roba = $robas->first();

        $response->assertRedirect(route('robas.index'));
    }

    #[Test]
    public function show_displays_view(): void
    {
        $roba = Roba::factory()->create();

        $response = $this->get(route('robas.show', $roba));

        $response->assertOk();
        $response->assertViewIs('roba.show');
        $response->assertViewHas('roba', $roba);
    }
}
