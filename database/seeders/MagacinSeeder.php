<?php

namespace Database\Seeders;

use App\Models\Magacin;
use Illuminate\Database\Seeder;

class MagacinSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $magacini = [
            [
                'naziv' => 'Centralni magacin Beograd',
                'adresa' => 'Bulevar kralja Aleksandra 142, 11000 Beograd',
            ],
            [
                'naziv' => 'Magacin Novi Sad',
                'adresa' => 'Futoška ulica 58, 21000 Novi Sad',
            ],
            [
                'naziv' => 'Apoteka Niš — Magacin',
                'adresa' => 'Obrenovićeva 27, 18000 Niš',
            ],
        ];

        foreach ($magacini as $magacin) {
            Magacin::firstOrCreate(
                ['naziv' => $magacin['naziv']],
                $magacin,
            );
        }
    }
}
