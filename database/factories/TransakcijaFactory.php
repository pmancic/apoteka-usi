<?php

namespace Database\Factories;

use App\Models\Zaposleni;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransakcijaFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'zaposleni_id' => Zaposleni::factory(),
            'datum' => fake()->dateTime(),
            'tip' => fake()->randomElement(['prijem', 'prodaja', 'rashod']),
            'razlog' => fake()->text(),
        ];
    }
}
