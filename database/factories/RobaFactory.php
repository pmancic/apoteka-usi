<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RobaFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'sifra' => fake()->regexify('[A-Za-z0-9]{50}'),
            'naziv' => fake()->regexify('[A-Za-z0-9]{150}'),
            'opis' => fake()->text(),
        ];
    }
}
