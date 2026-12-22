<?php

namespace Tests\Feature\Http\Controllers;

use App\Http\Controllers\IzvestajController;
use App\Http\Requests\IzvestajStoreRequest;
use App\Models\Izvestaj;
use App\Models\Zaposleni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see IzvestajController
 */
final class IzvestajControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $izvestajs = Izvestaj::factory()->count(3)->create();

        $response = $this->get(route('izvestajs.index'));

        $response->assertOk();
        $response->assertViewIs('izvestaj.index');
        $response->assertViewHas('izvestajs', $izvestajs);
    }

    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('izvestajs.create'));

        $response->assertOk();
        $response->assertViewIs('izvestaj.create');
    }

    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            IzvestajController::class,
            'store',
            IzvestajStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $zaposleni = Zaposleni::factory()->create();
        $datum = Carbon::parse(fake()->dateTime());
        $opis = fake()->text();
        $tip = fake()->randomElement(['prijem', 'prodaja', 'rashod']);

        $response = $this->post(route('izvestajs.store'), [
            'zaposleni_id' => $zaposleni->id,
            'datum' => $datum->toDateTimeString(),
            'opis' => $opis,
            'tip' => $tip,
        ]);

        $izvestajs = Izvestaj::query()
            ->where('zaposleni_id', $zaposleni->id)
            ->where('datum', $datum)
            ->where('opis', $opis)
            ->where('tip', $tip)
            ->get();
        $this->assertCount(1, $izvestajs);
        $izvestaj = $izvestajs->first();

        $response->assertRedirect(route('izvestajs.index'));
    }

    #[Test]
    public function show_displays_view(): void
    {
        $izvestaj = Izvestaj::factory()->create();

        $response = $this->get(route('izvestajs.show', $izvestaj));

        $response->assertOk();
        $response->assertViewIs('izvestaj.show');
        $response->assertViewHas('izvestaj', $izvestaj);
    }
}
