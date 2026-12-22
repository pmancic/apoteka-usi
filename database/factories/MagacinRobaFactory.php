<?php

namespace Database\Factories;

use App\Models\Magacin;
use App\Models\Roba;
use Illuminate\Database\Eloquent\Factories\Factory;

class MagacinRobaFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'magacin_id' => Magacin::factory(),
            'roba_id' => Roba::factory(),
            'kolicina' => fake()->randomNumber(),
        ];
    }
}
