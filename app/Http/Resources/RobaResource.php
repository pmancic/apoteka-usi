<?php

namespace App\Http\Resources;

use App\Models\Roba;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Roba
 */
class RobaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'sifra' => $this->sifra,
            'naziv' => $this->naziv,
            'opis' => $this->opis,
            'cena' => (float) $this->cena,
            'rok_trajanja' => $this->rok_trajanja?->toDateString(),
            'min_kolicina' => (int) $this->min_kolicina,
            'ukupna_kolicina' => $this->ukupnaKolicina(),
            'istekao_rok' => $this->istekaoRok(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
