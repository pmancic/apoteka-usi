<?php

namespace Tests\Feature;

use App\Models\Magacin;
use App\Models\MagacinRoba;
use App\Models\Roba;
use App\Models\Transakcija;
use App\Models\Zaposleni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class TransakcijaTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function rashod_zahteva_razlog_i_umanjuje_stanje_zaliha(): void
    {
        $apotekar = Zaposleni::factory()->create(['uloga' => 'apotekar']);
        $magacin = Magacin::factory()->create();
        $roba = Roba::factory()->create(['cena' => 400]);

        MagacinRoba::create([
            'magacin_id' => $magacin->id,
            'roba_id' => $roba->id,
            'kolicina' => 10,
        ]);

        // Bez razloga rashod ne prolazi validaciju
        $this->actingAs($apotekar)->post(route('transakcijas.store'), [
            'datum' => now()->format('Y-m-d\TH:i'),
            'tip' => 'rashod',
            'razlog' => '',
            'stavke' => [
                ['magacin_id' => $magacin->id, 'roba_id' => $roba->id, 'cena' => 400, 'kolicina' => 3],
            ],
        ])->assertSessionHasErrors('razlog');

        // Sa unetim razlogom kreira se rashod i umanjuje stanje sa 10 na 7
        $response = $this->actingAs($apotekar)->post(route('transakcijas.store'), [
            'datum' => now()->format('Y-m-d\TH:i'),
            'tip' => 'rashod',
            'razlog' => 'Istekao rok trajanja',
            'stavke' => [
                ['magacin_id' => $magacin->id, 'roba_id' => $roba->id, 'cena' => 400, 'kolicina' => 3],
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
    public function prodaja_odbija_nedovoljnu_kolicinu_na_stanju(): void
    {
        $apotekar = Zaposleni::factory()->create(['uloga' => 'apotekar']);
        $magacin = Magacin::factory()->create();
        $roba = Roba::factory()->create(['cena' => 250]);

        MagacinRoba::create([
            'magacin_id' => $magacin->id,
            'roba_id' => $roba->id,
            'kolicina' => 2,
        ]);

        $response = $this->actingAs($apotekar)->post(route('transakcijas.store'), [
            'datum' => now()->format('Y-m-d\TH:i'),
            'tip' => 'prodaja',
            'stavke' => [
                ['magacin_id' => $magacin->id, 'roba_id' => $roba->id, 'cena' => 250, 'kolicina' => 5],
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
}
