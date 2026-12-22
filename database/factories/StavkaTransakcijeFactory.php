<?php

namespace Database\Factories;

use App\Models\Magacin;
use App\Models\Roba;
use App\Models\Transakcija;
use Illuminate\Database\Eloquent\Factories\Factory;

class StavkaTransakcijeFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'transakcija_id' => Transakcija::factory(),
            'magacin_id' => Magacin::factory(),
            'roba_id' => Roba::factory(),
            'cena' => fake()->randomFloat(2, 0, 99999999.99),
            'kolicina' => fake()->randomNumber(),
        ];
    }
}
