<?php

namespace Tests\Feature;

use App\Models\Roba;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RobaApiTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function api_vraca_json_kolekciju_i_kreira_novu_robu(): void
    {
        Roba::factory()->create(['sifra' => 'LEK-001', 'naziv' => 'Brufen 400mg', 'cena' => 420]);

        $this->getJson('/api/roba')
            ->assertOk()
            ->assertJsonFragment(['sifra' => 'LEK-001', 'naziv' => 'Brufen 400mg']);

        $this->postJson('/api/roba', [
            'sifra' => 'LEK-002',
            'naziv' => 'Paracetamol 500mg',
            'cena' => 240,
        ])->assertCreated()
            ->assertJsonPath('data.sifra', 'LEK-002');
    }
}
