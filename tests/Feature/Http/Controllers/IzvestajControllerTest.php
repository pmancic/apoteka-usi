<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Izvestaj;
use App\Models\Zaposleni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class IzvestajControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function apotekar_cannot_access_reports(): void
    {
        $apotekar = Zaposleni::factory()->create(['uloga' => 'apotekar']);

        $this->actingAs($apotekar)->get(route('izvestajs.index'))->assertForbidden();
        $this->actingAs($apotekar)->get(route('izvestajs.create'))->assertForbidden();
    }

    #[Test]
    public function magistar_can_view_and_create_reports(): void
    {
        $magistar = Zaposleni::factory()->create(['uloga' => 'magistar_farmacije']);
        Izvestaj::factory()->count(2)->create(['zaposleni_id' => $magistar->id]);

        $this->actingAs($magistar)->get(route('izvestajs.index'))
            ->assertOk()
            ->assertViewIs('izvestaj.index');

        $response = $this->actingAs($magistar)->post(route('izvestajs.store'), [
            'datum' => now()->format('Y-m-d\TH:i'),
            'opis' => 'Mesečni izveštaj prodaje.',
            'tip' => 'prodaja',
        ]);

        $izvestaj = Izvestaj::query()->where('opis', 'Mesečni izveštaj prodaje.')->firstOrFail();
        $response->assertRedirect(route('izvestajs.show', $izvestaj));
        $this->assertSame($magistar->id, $izvestaj->zaposleni_id);
    }

    #[Test]
    public function show_displays_view_for_magistar(): void
    {
        $magistar = Zaposleni::factory()->create(['uloga' => 'magistar_farmacije']);
        $izvestaj = Izvestaj::factory()->create(['zaposleni_id' => $magistar->id]);

        $this->actingAs($magistar)->get(route('izvestajs.show', $izvestaj))
            ->assertOk()
            ->assertViewIs('izvestaj.show');
    }
}
