<?php

namespace Database\Seeders;

use App\Models\Zaposleni;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ZaposleniSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $zaposlenis = [
            [
                'ime' => 'Marko',
                'prezime' => 'Petrović',
                'username' => 'mpetrovic',
                'password' => Hash::make('password'),
                'uloga' => 'magistar_farmacije',
            ],
            [
                'ime' => 'Jelena',
                'prezime' => 'Jovanović',
                'username' => 'jjovanovic',
                'password' => Hash::make('password'),
                'uloga' => 'apotekar',
            ],
            [
                'ime' => 'Nikola',
                'prezime' => 'Nikolić',
                'username' => 'nnikolic',
                'password' => Hash::make('password'),
                'uloga' => 'magacioner',
            ],
            [
                'ime' => 'Ana',
                'prezime' => 'Stojanović',
                'username' => 'astojanovic',
                'password' => Hash::make('password'),
                'uloga' => 'apotekar',
            ],
            [
                'ime' => 'Stefan',
                'prezime' => 'Ilić',
                'username' => 'silic',
                'password' => Hash::make('password'),
                'uloga' => 'magacioner',
            ],
        ];

        foreach ($zaposlenis as $zaposleni) {
            Zaposleni::updateOrCreate(
                ['username' => $zaposleni['username']],
                $zaposleni,
            );
        }
    }
}
