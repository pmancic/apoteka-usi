<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MagacinFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'naziv' => fake()->regexify('[A-Za-z0-9]{150}'),
            'adresa' => fake()->regexify('[A-Za-z0-9]{255}'),
        ];
    }
}
