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
    public function magistar_can_create_update_and_delete_magacin(): void
    {
        $magistar = Zaposleni::factory()->create(['uloga' => 'magistar_farmacije']);

        $this->actingAs($magistar)->get(route('magacins.create'))->assertOk();

        $this->actingAs($magistar)->post(route('magacins.store'), [
            'naziv' => 'Magacin Subotica',
            'adresa' => 'Korzo 10',
        ]);

        $magacin = Magacin::query()->where('naziv', 'Magacin Subotica')->firstOrFail();

        $this->actingAs($magistar)->put(route('magacins.update', $magacin), [
            'naziv' => 'Magacin Subotica Centar',
            'adresa' => 'Korzo 12',
        ])->assertRedirect(route('magacins.show', $magacin));

        $this->assertSame('Magacin Subotica Centar', $magacin->fresh()->naziv);

        $this->actingAs($magistar)->delete(route('magacins.destroy', $magacin))
            ->assertRedirect(route('magacins.index'));

        $this->assertModelMissing($magacin);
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
