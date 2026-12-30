<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ZaposleniFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'ime' => fake()->regexify('[A-Za-z0-9]{100}'),
            'prezime' => fake()->regexify('[A-Za-z0-9]{100}'),
            'username' => fake()->userName(),
            'password' => fake()->password(),
            'uloga' => fake()->randomElement(['magacioner', 'apotekar', 'magistar_farmacije']),
        ];
    }
}
