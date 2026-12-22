<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Roba;
use App\Models\Zaposleni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RobaControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function index_displays_view(): void
    {
        $user = Zaposleni::factory()->create(['uloga' => 'apotekar']);
        Roba::factory()->count(3)->create();

        $this->actingAs($user)->get(route('robas.index'))
            ->assertOk()
            ->assertViewIs('roba.index');
    }

    #[Test]
    public function magistar_can_create_roba_with_price(): void
    {
        $magistar = Zaposleni::factory()->create(['uloga' => 'magistar_farmacije']);

        $response = $this->actingAs($magistar)->post(route('robas.store'), [
            'sifra' => 'LEK-999',
            'naziv' => 'Test Lek',
            'cena' => 350.50,
            'min_kolicina' => 12,
        ]);

        $roba = Roba::query()->where('sifra', 'LEK-999')->firstOrFail();
        $response->assertRedirect(route('robas.show', $roba));
        $this->assertEquals(350.50, (float) $roba->cena);
    }

    #[Test]
    public function magacioner_and_apotekar_cannot_create_roba(): void
    {
        $magacioner = Zaposleni::factory()->create(['uloga' => 'magacioner']);
        $apotekar = Zaposleni::factory()->create(['uloga' => 'apotekar']);

        $this->actingAs($magacioner)->get(route('robas.create'))->assertForbidden();
        $this->actingAs($apotekar)->get(route('robas.create'))->assertForbidden();
    }

    #[Test]
    public function magistar_can_update_and_delete_roba(): void
    {
        $magistar = Zaposleni::factory()->create(['uloga' => 'magistar_farmacije']);
        $roba = Roba::factory()->create();

        $this->actingAs($magistar)->get(route('robas.edit', $roba))->assertOk();

        $this->actingAs($magistar)->put(route('robas.update', $roba), [
            'sifra' => $roba->sifra,
            'naziv' => 'Izmenjen naziv',
            'cena' => 123.45,
        ])->assertRedirect(route('robas.show', $roba));

        $this->assertSame('Izmenjen naziv', $roba->fresh()->naziv);

        $this->actingAs($magistar)->delete(route('robas.destroy', $roba))
            ->assertRedirect(route('robas.index'));
        $this->assertModelMissing($roba);
    }

    #[Test]
    public function apotekar_cannot_edit_or_delete_roba(): void
    {
        $apotekar = Zaposleni::factory()->create(['uloga' => 'apotekar']);
        $roba = Roba::factory()->create();

        $this->actingAs($apotekar)->get(route('robas.edit', $roba))->assertForbidden();
        $this->actingAs($apotekar)->delete(route('robas.destroy', $roba))->assertForbidden();
    }

    #[Test]
    public function show_displays_view(): void
    {
        $user = Zaposleni::factory()->create(['uloga' => 'apotekar']);
        $roba = Roba::factory()->create();

        $this->actingAs($user)->get(route('robas.show', $roba))
            ->assertOk()
            ->assertViewIs('roba.show');
    }
}
