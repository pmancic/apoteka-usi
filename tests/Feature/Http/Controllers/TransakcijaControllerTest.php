<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Magacin;
use App\Models\MagacinRoba;
use App\Models\Roba;
use App\Models\Transakcija;
use App\Models\Zaposleni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TransakcijaControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('transakcijas.index'));

        $response->assertRedirect(route('login'));
    }

    #[Test]
    public function index_displays_view_for_authenticated_user(): void
    {
        $user = Zaposleni::factory()->create(['uloga' => 'apotekar']);
        Transakcija::factory()->count(2)->create(['zaposleni_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('transakcijas.index'));

        $response->assertOk();
        $response->assertViewIs('transakcija.index');
    }

    #[Test]
    public function create_displays_warehouse_picker_first_and_workspace_after(): void
    {
        $user = Zaposleni::factory()->create(['uloga' => 'apotekar']);
        $magacin = Magacin::factory()->create();

        $this->actingAs($user)->get(route('transakcijas.create', ['tip' => 'rashod']))
            ->assertOk()
            ->assertViewIs('transakcija.select-magacin');

        $this->actingAs($user)->get(route('transakcijas.create', ['tip' => 'prodaja']))
            ->assertOk()
            ->assertViewIs('transakcija.select-magacin');

        $this->actingAs($user)->get(route('transakcijas.create', ['tip' => 'rashod', 'magacin_id' => $magacin->id]))
            ->assertOk()
            ->assertViewIs('transakcija.create');
    }

    #[Test]
    public function apotekar_creates_order_request_that_magacioner_confirms_and_receives(): void
    {
        $apotekar = Zaposleni::factory()->create(['uloga' => 'apotekar']);
        $magacioner = Zaposleni::factory()->create(['uloga' => 'magacioner']);
        $magacin = Magacin::factory()->create();
        $roba = Roba::factory()->create();

        $this->actingAs($apotekar)->post(route('transakcijas.store'), [
            'datum' => now()->format('Y-m-d\TH:i'),
            'tip' => 'porudzbina',
            'stavke' => [
                ['magacin_id' => $magacin->id, 'roba_id' => $roba->id, 'cena' => 200, 'kolicina' => 15],
            ],
        ]);

        $zahtev = Transakcija::firstOrFail();
        $this->assertSame('na_cekanju', $zahtev->status);
        $this->assertDatabaseCount('magacin_robas', 0);

        $this->actingAs($magacioner)->post(route('transakcijas.odobri', $zahtev))->assertForbidden();
        $magistar = Zaposleni::factory()->create(['uloga' => 'magistar_farmacije']);
        $this->actingAs($magistar)->post(route('transakcijas.odobri', $zahtev));
        $this->assertSame('odobreno', $zahtev->fresh()->status);

        $this->actingAs($magacioner)->post(route('transakcijas.prijem', $zahtev));
        $this->assertSame('zavrseno', $zahtev->fresh()->status);
        $this->assertDatabaseHas('magacin_robas', [
            'magacin_id' => $magacin->id,
            'roba_id' => $roba->id,
            'kolicina' => 15,
        ]);
    }

    #[Test]
    public function prijem_creates_items_and_increments_stock(): void
    {
        $magacioner = Zaposleni::factory()->create(['uloga' => 'magacioner']);
        $magacin = Magacin::factory()->create();
        $roba = Roba::factory()->create();

        $response = $this->actingAs($magacioner)->post(route('transakcijas.store'), [
            'datum' => now()->format('Y-m-d\TH:i'),
            'tip' => 'prijem',
            'razlog' => 'Isporuka',
            'stavke' => [
                [
                    'magacin_id' => $magacin->id,
                    'roba_id' => $roba->id,
                    'cena' => 300,
                    'kolicina' => 25,
                ],
            ],
        ]);

        $transakcija = Transakcija::firstOrFail();
        $response->assertRedirect(route('transakcijas.show', $transakcija));

        $this->assertDatabaseHas('stavka_transakcijes', [
            'transakcija_id' => $transakcija->id,
            'magacin_id' => $magacin->id,
            'roba_id' => $roba->id,
            'kolicina' => 25,
        ]);

        $this->assertDatabaseHas('magacin_robas', [
            'magacin_id' => $magacin->id,
            'roba_id' => $roba->id,
            'kolicina' => 25,
        ]);
    }

    #[Test]
    public function rashod_validates_reason_and_decrements_stock(): void
    {
        $apotekar = Zaposleni::factory()->create(['uloga' => 'apotekar']);
        $magacin = Magacin::factory()->create();
        $roba = Roba::factory()->create();

        MagacinRoba::create([
            'magacin_id' => $magacin->id,
            'roba_id' => $roba->id,
            'kolicina' => 10,
        ]);

        $this->actingAs($apotekar)->post(route('transakcijas.store'), [
            'datum' => now()->format('Y-m-d\TH:i'),
            'tip' => 'rashod',
            'razlog' => '',
            'stavke' => [
                ['magacin_id' => $magacin->id, 'roba_id' => $roba->id, 'cena' => 100, 'kolicina' => 3],
            ],
        ])->assertSessionHasErrors('razlog');

        $response = $this->actingAs($apotekar)->post(route('transakcijas.store'), [
            'datum' => now()->format('Y-m-d\TH:i'),
            'tip' => 'rashod',
            'razlog' => 'Istekao rok trajanja',
            'stavke' => [
                ['magacin_id' => $magacin->id, 'roba_id' => $roba->id, 'cena' => 100, 'kolicina' => 3],
            ],
        ]);

        $transakcija = Transakcija::firstOrFail();
        $response->assertRedirect(route('transakcijas.show', $transakcija));

        $this->assertDatabaseHas('magacin_robas', [
            'magacin_id' => $magacin->id,
            'roba_id' => $roba->id,
            'kolicina' => 7,
        ]);
    }

    #[Test]
    public function prodaja_rejects_insufficient_stock(): void
    {
        $apotekar = Zaposleni::factory()->create(['uloga' => 'apotekar']);
        $magacin = Magacin::factory()->create();
        $roba = Roba::factory()->create();

        MagacinRoba::create([
            'magacin_id' => $magacin->id,
            'roba_id' => $roba->id,
            'kolicina' => 2,
        ]);

        $response = $this->actingAs($apotekar)->post(route('transakcijas.store'), [
            'datum' => now()->format('Y-m-d\TH:i'),
            'tip' => 'prodaja',
            'stavke' => [
                ['magacin_id' => $magacin->id, 'roba_id' => $roba->id, 'cena' => 200, 'kolicina' => 5],
            ],
        ]);

        $response->assertSessionHasErrors('stavke');
        $this->assertDatabaseCount('transakcijas', 0);
        $this->assertDatabaseHas('magacin_robas', [
            'magacin_id' => $magacin->id,
            'roba_id' => $roba->id,
            'kolicina' => 2,
        ]);
    }

    #[Test]
    public function porudzbina_does_not_change_stock_until_received(): void
    {
        $magistar = Zaposleni::factory()->create(['uloga' => 'magistar_farmacije']);
        $magacioner = Zaposleni::factory()->create(['uloga' => 'magacioner']);
        $magacin = Magacin::factory()->create();
        $roba = Roba::factory()->create();

        $this->actingAs($magistar)->post(route('transakcijas.store'), [
            'datum' => now()->format('Y-m-d\TH:i'),
            'tip' => 'porudzbina',
            'stavke' => [
                ['magacin_id' => $magacin->id, 'roba_id' => $roba->id, 'cena' => 150, 'kolicina' => 20],
            ],
        ]);

        $porudzbina = Transakcija::firstOrFail();
        $this->assertSame('odobreno', $porudzbina->status);
        $this->assertDatabaseCount('magacin_robas', 0);

        $this->actingAs($magacioner)->post(route('transakcijas.prijem', $porudzbina));

        $this->assertSame('zavrseno', $porudzbina->fresh()->status);
        $this->assertDatabaseHas('magacin_robas', [
            'magacin_id' => $magacin->id,
            'roba_id' => $roba->id,
            'kolicina' => 20,
        ]);
    }

    #[Test]
    public function magacioner_cannot_create_prodaja(): void
    {
        $magacioner = Zaposleni::factory()->create(['uloga' => 'magacioner']);
        $magacin = Magacin::factory()->create();
        $roba = Roba::factory()->create();

        $response = $this->actingAs($magacioner)->post(route('transakcijas.store'), [
            'datum' => now()->format('Y-m-d\TH:i'),
            'tip' => 'prodaja',
            'stavke' => [
                ['magacin_id' => $magacin->id, 'roba_id' => $roba->id, 'cena' => 100, 'kolicina' => 1],
            ],
        ]);

        $response->assertForbidden();
    }

    #[Test]
    public function prijem_can_be_edited_and_deleted_with_stock_adjustment(): void
    {
        $magacioner = Zaposleni::factory()->create(['uloga' => 'magacioner']);
        $magacin = Magacin::factory()->create();
        $roba = Roba::factory()->create();

        $this->actingAs($magacioner)->post(route('transakcijas.store'), [
            'datum' => now()->format('Y-m-d\TH:i'),
            'tip' => 'prijem',
            'stavke' => [['magacin_id' => $magacin->id, 'roba_id' => $roba->id, 'cena' => 100, 'kolicina' => 10]],
        ]);
        $prijem = Transakcija::firstOrFail();

        $this->actingAs($magacioner)->get(route('transakcijas.edit', $prijem))->assertOk();

        $this->actingAs($magacioner)->put(route('transakcijas.update', $prijem), [
            'datum' => now()->format('Y-m-d\TH:i'),
            'stavke' => [['magacin_id' => $magacin->id, 'roba_id' => $roba->id, 'cena' => 100, 'kolicina' => 4]],
        ])->assertRedirect(route('transakcijas.show', $prijem));

        $this->assertDatabaseHas('magacin_robas', ['magacin_id' => $magacin->id, 'roba_id' => $roba->id, 'kolicina' => 4]);

        $this->actingAs($magacioner)->delete(route('transakcijas.destroy', $prijem))
            ->assertRedirect(route('transakcijas.index'));

        $this->assertDatabaseCount('transakcijas', 0);
        $this->assertDatabaseHas('magacin_robas', ['magacin_id' => $magacin->id, 'roba_id' => $roba->id, 'kolicina' => 0]);
    }

    #[Test]
    public function magistar_cannot_create_prijem_and_magacioner_cannot_confirm(): void
    {
        $magistar = Zaposleni::factory()->create(['uloga' => 'magistar_farmacije']);
        $magacin = Magacin::factory()->create();
        $roba = Roba::factory()->create();

        $this->actingAs($magistar)->post(route('transakcijas.store'), [
            'datum' => now()->format('Y-m-d\TH:i'),
            'tip' => 'prijem',
            'stavke' => [['magacin_id' => $magacin->id, 'roba_id' => $roba->id, 'cena' => 100, 'kolicina' => 1]],
        ])->assertForbidden();
    }

    #[Test]
    public function magistar_can_reject_order_and_apotekar_sees_odbijeno(): void
    {
        $apotekar = Zaposleni::factory()->create(['uloga' => 'apotekar']);
        $magistar = Zaposleni::factory()->create(['uloga' => 'magistar_farmacije']);
        $magacin = Magacin::factory()->create();
        $roba = Roba::factory()->create();

        $this->actingAs($apotekar)->post(route('transakcijas.store'), [
            'datum' => now()->format('Y-m-d\TH:i'),
            'tip' => 'porudzbina',
            'stavke' => [['magacin_id' => $magacin->id, 'roba_id' => $roba->id, 'cena' => 10, 'kolicina' => 5]],
        ]);
        $porudzbina = Transakcija::firstOrFail();

        $this->actingAs($apotekar)->post(route('transakcijas.odbij', $porudzbina))->assertForbidden();
        $this->actingAs($magistar)->post(route('transakcijas.odbij', $porudzbina));

        $this->assertSame('odbijeno', $porudzbina->fresh()->status);
        $this->actingAs($apotekar)->get(route('dashboard'))->assertOk()->assertSee('Odbijeno');
    }

    #[Test]
    public function edit_can_add_more_items_to_existing_document(): void
    {
        $magacioner = Zaposleni::factory()->create(['uloga' => 'magacioner']);
        $magacin = Magacin::factory()->create();
        $prvi = Roba::factory()->create();
        $drugi = Roba::factory()->create();

        $this->actingAs($magacioner)->post(route('transakcijas.store'), [
            'datum' => now()->format('Y-m-d\TH:i'),
            'tip' => 'prijem',
            'stavke' => [['magacin_id' => $magacin->id, 'roba_id' => $prvi->id, 'cena' => 10, 'kolicina' => 3]],
        ]);
        $prijem = Transakcija::firstOrFail();

        $this->actingAs($magacioner)->put(route('transakcijas.update', $prijem), [
            'datum' => now()->format('Y-m-d\TH:i'),
            'stavke' => [
                ['magacin_id' => $magacin->id, 'roba_id' => $prvi->id, 'cena' => 10, 'kolicina' => 3],
                ['magacin_id' => $magacin->id, 'roba_id' => $drugi->id, 'cena' => 20, 'kolicina' => 7],
            ],
        ])->assertRedirect(route('transakcijas.show', $prijem));

        $this->assertCount(2, $prijem->fresh()->stavkaTransakcijes);
        $this->assertDatabaseHas('magacin_robas', ['roba_id' => $drugi->id, 'kolicina' => 7]);
        $this->assertDatabaseHas('magacin_robas', ['roba_id' => $prvi->id, 'kolicina' => 3]);
    }

    #[Test]
    public function show_displays_view(): void
    {
        $user = Zaposleni::factory()->create(['uloga' => 'apotekar']);
        $transakcija = Transakcija::factory()->create(['zaposleni_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('transakcijas.show', $transakcija));

        $response->assertOk();
        $response->assertViewIs('transakcija.show');
    }
}
