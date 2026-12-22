<?php

namespace Tests\Feature\Api;

use App\Models\Roba;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RobaApiTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function index_returns_json_collection_of_roba(): void
    {
        Roba::factory()->create(['sifra' => 'API-001', 'naziv' => 'Brufen 400mg', 'cena' => 420]);
        Roba::factory()->create(['sifra' => 'API-002', 'naziv' => 'Paracetamol', 'cena' => 240]);

        $response = $this->getJson('/api/roba');

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment(['sifra' => 'API-001', 'naziv' => 'Brufen 400mg']);
    }

    #[Test]
    public function store_creates_roba_and_returns_201(): void
    {
        $response = $this->postJson('/api/roba', [
            'sifra' => 'API-100',
            'naziv' => 'Vitamin D3',
            'opis' => 'Kapsule 2000 IU',
            'cena' => 650.00,
            'min_kolicina' => 15,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.sifra', 'API-100')
            ->assertJsonPath('data.naziv', 'Vitamin D3');

        $this->assertDatabaseHas('robas', ['sifra' => 'API-100']);
    }

    #[Test]
    public function show_update_and_destroy_work_over_json_api(): void
    {
        $roba = Roba::factory()->create(['sifra' => 'API-200', 'naziv' => 'Stari Naziv', 'cena' => 300]);

        $this->getJson("/api/roba/{$roba->id}")
            ->assertOk()
            ->assertJsonPath('data.sifra', 'API-200');

        $this->putJson("/api/roba/{$roba->id}", [
            'naziv' => 'Novi Naziv',
            'cena' => 350.50,
        ])->assertOk()
            ->assertJsonPath('data.naziv', 'Novi Naziv');

        $this->deleteJson("/api/roba/{$roba->id}")->assertNoContent();
        $this->assertModelMissing($roba);
    }

    #[Test]
    public function store_returns_422_on_validation_error(): void
    {
        $this->postJson('/api/roba', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['sifra', 'naziv', 'cena']);
    }
}
