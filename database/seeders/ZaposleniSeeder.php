<?php

namespace Database\Seeders;

use App\Models\Magacin;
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
        $magacini = Magacin::all()->keyBy('naziv');

        $zaposlenis = [
            [
                'ime' => 'Marko',
                'prezime' => 'Petrović',
                'username' => 'mpetrovic',
                'password' => Hash::make('password'),
                'uloga' => 'magistar_farmacije',
                'magacin_id' => null,
            ],
            [
                'ime' => 'Jelena',
                'prezime' => 'Jovanović',
                'username' => 'jjovanovic',
                'password' => Hash::make('password'),
                'uloga' => 'apotekar',
                'magacin_id' => $magacini->get('Centralni magacin Beograd')?->id,
            ],
            [
                'ime' => 'Nikola',
                'prezime' => 'Nikolić',
                'username' => 'nnikolic',
                'password' => Hash::make('password'),
                'uloga' => 'magacioner',
                'magacin_id' => $magacini->get('Centralni magacin Beograd')?->id,
            ],
            [
                'ime' => 'Ana',
                'prezime' => 'Stojanović',
                'username' => 'astojanovic',
                'password' => Hash::make('password'),
                'uloga' => 'apotekar',
                'magacin_id' => $magacini->get('Apoteka Niš — Magacin')?->id,
            ],
            [
                'ime' => 'Stefan',
                'prezime' => 'Ilić',
                'username' => 'silic',
                'password' => Hash::make('password'),
                'uloga' => 'magacioner',
                'magacin_id' => $magacini->get('Magacin Novi Sad')?->id,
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
