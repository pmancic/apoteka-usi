<?php

namespace Tests\Feature\Http\Controllers;

use App\Http\Controllers\TransakcijaController;
use App\Http\Requests\TransakcijaStoreRequest;
use App\Models\Transakcija;
use App\Models\Zaposleni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see TransakcijaController
 */
final class TransakcijaControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $transakcijas = Transakcija::factory()->count(3)->create();

        $response = $this->get(route('transakcijas.index'));

        $response->assertOk();
        $response->assertViewIs('transakcija.index');
        $response->assertViewHas('transakcijas', $transakcijas);
    }

    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('transakcijas.create'));

        $response->assertOk();
        $response->assertViewIs('transakcija.create');
    }

    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            TransakcijaController::class,
            'store',
            TransakcijaStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $zaposleni = Zaposleni::factory()->create();
        $datum = Carbon::parse(fake()->dateTime());
        $tip = fake()->randomElement(['prijem', 'prodaja', 'rashod']);

        $response = $this->post(route('transakcijas.store'), [
            'zaposleni_id' => $zaposleni->id,
            'datum' => $datum->toDateTimeString(),
            'tip' => $tip,
        ]);

        $transakcijas = Transakcija::query()
            ->where('zaposleni_id', $zaposleni->id)
            ->where('datum', $datum)
            ->where('tip', $tip)
            ->get();
        $this->assertCount(1, $transakcijas);
        $transakcija = $transakcijas->first();

        $response->assertRedirect(route('transakcijas.index'));
        $response->assertSessionHas('transakcija.id', $transakcija->id);
    }

    #[Test]
    public function show_displays_view(): void
    {
        $transakcija = Transakcija::factory()->create();

        $response = $this->get(route('transakcijas.show', $transakcija));

        $response->assertOk();
        $response->assertViewIs('transakcija.show');
        $response->assertViewHas('transakcija', $transakcija);
    }
}
