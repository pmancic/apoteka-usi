<?php

namespace Database\Seeders;

use App\Models\Magacin;
use App\Models\Roba;
use App\Models\StavkaTransakcije;
use App\Models\Transakcija;
use App\Models\Zaposleni;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class TransakcijaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $zaposlenis = Zaposleni::all()->keyBy('username');
        $magacini = Magacin::all()->keyBy('naziv');
        $roba = Roba::all()->keyBy('sifra');

        if ($zaposlenis->isEmpty() || $magacini->isEmpty() || $roba->isEmpty()) {
            return;
        }

        $transakcije = [
            [
                'username' => 'nnikolic',
                'datum' => Carbon::now()->subDays(12)->setTime(9, 30),
                'tip' => 'prijem',
                'status' => 'zavrseno',
                'razlog' => 'Redovna isporuka od dobavljača Galenika Distribution.',
                'stavke' => [
                    ['magacin' => 'Centralni magacin Beograd', 'sifra' => 'LEK-001', 'cena' => 320.00, 'kolicina' => 50],
                    ['magacin' => 'Centralni magacin Beograd', 'sifra' => 'LEK-002', 'cena' => 180.00, 'kolicina' => 100],
                    ['magacin' => 'Centralni magacin Beograd', 'sifra' => 'SUP-001', 'cena' => 450.00, 'kolicina' => 40],
                ],
            ],
            [
                'username' => 'jjovanovic',
                'datum' => Carbon::now()->subDays(9)->setTime(14, 15),
                'tip' => 'prodaja',
                'status' => 'zavrseno',
                'razlog' => null,
                'stavke' => [
                    ['magacin' => 'Centralni magacin Beograd', 'sifra' => 'LEK-001', 'cena' => 420.00, 'kolicina' => 5],
                    ['magacin' => 'Centralni magacin Beograd', 'sifra' => 'LEK-005', 'cena' => 590.00, 'kolicina' => 3],
                    ['magacin' => 'Centralni magacin Beograd', 'sifra' => 'LEK-006', 'cena' => 490.00, 'kolicina' => 4],
                ],
            ],
            [
                'username' => 'silic',
                'datum' => Carbon::now()->subDays(7)->setTime(11, 0),
                'tip' => 'prijem',
                'status' => 'zavrseno',
                'razlog' => 'Dopuna zaliha za ogranak Novi Sad.',
                'stavke' => [
                    ['magacin' => 'Magacin Novi Sad', 'sifra' => 'SUP-001', 'cena' => 445.00, 'kolicina' => 60],
                    ['magacin' => 'Magacin Novi Sad', 'sifra' => 'SUP-003', 'cena' => 780.00, 'kolicina' => 25],
                ],
            ],
            [
                'username' => 'mpetrovic',
                'datum' => Carbon::now()->subDays(5)->setTime(16, 40),
                'tip' => 'rashod',
                'status' => 'zavrseno',
                'razlog' => 'Istekao rok trajanja za seriju B2024-11.',
                'stavke' => [
                    ['magacin' => 'Magacin Novi Sad', 'sifra' => 'SUP-002', 'cena' => 680.00, 'kolicina' => 8],
                    ['magacin' => 'Apoteka Niš — Magacin', 'sifra' => 'SUP-001', 'cena' => 520.00, 'kolicina' => 5],
                ],
            ],
            [
                'username' => 'astojanovic',
                'datum' => Carbon::now()->subDays(2)->setTime(10, 20),
                'tip' => 'prodaja',
                'status' => 'zavrseno',
                'razlog' => 'Prodaja na šalteru uz recept i OTC artikli.',
                'stavke' => [
                    ['magacin' => 'Apoteka Niš — Magacin', 'sifra' => 'LEK-004', 'cena' => 860.00, 'kolicina' => 2],
                    ['magacin' => 'Apoteka Niš — Magacin', 'sifra' => 'SUP-004', 'cena' => 1150.00, 'kolicina' => 1],
                    ['magacin' => 'Apoteka Niš — Magacin', 'sifra' => 'POM-001', 'cena' => 980.00, 'kolicina' => 2],
                ],
            ],
            [
                'username' => 'mpetrovic',
                'datum' => Carbon::now()->subDay()->setTime(13, 5),
                'tip' => 'rashod',
                'status' => 'zavrseno',
                'razlog' => 'Oštećena ambalaža prilikom transporta.',
                'stavke' => [
                    ['magacin' => 'Centralni magacin Beograd', 'sifra' => 'KOZ-001', 'cena' => 540.00, 'kolicina' => 3],
                ],
            ],
            [
                'username' => 'mpetrovic',
                'datum' => Carbon::now()->subHours(4),
                'tip' => 'porudzbina',
                'status' => 'odobreno',
                'razlog' => 'Hitna dopuna artikala sa niskim zalihama.',
                'stavke' => [
                    ['magacin' => 'Magacin Novi Sad', 'sifra' => 'SUP-002', 'cena' => 620.00, 'kolicina' => 40],
                    ['magacin' => 'Apoteka Niš — Magacin', 'sifra' => 'SUP-001', 'cena' => 480.00, 'kolicina' => 30],
                ],
            ],
            [
                'username' => 'astojanovic',
                'datum' => Carbon::now()->subHours(2),
                'tip' => 'porudzbina',
                'status' => 'odbijeno',
                'razlog' => 'Količina nije opravdana.',
                'stavke' => [
                    ['magacin' => 'Apoteka Niš — Magacin', 'sifra' => 'LEK-001', 'cena' => 320.00, 'kolicina' => 500],
                ],
            ],
            [
                'username' => 'jjovanovic',
                'datum' => Carbon::now()->subHours(1),
                'tip' => 'porudzbina',
                'status' => 'na_cekanju',
                'razlog' => 'Ponestaje na šalteru, potrebna dopuna.',
                'stavke' => [
                    ['magacin' => 'Centralni magacin Beograd', 'sifra' => 'LEK-004', 'cena' => 860.00, 'kolicina' => 15],
                    ['magacin' => 'Centralni magacin Beograd', 'sifra' => 'POM-001', 'cena' => 980.00, 'kolicina' => 10],
                ],
            ],
        ];

        foreach ($transakcije as $podaci) {
            $zaposleni = $zaposlenis->get($podaci['username']);
            if (! $zaposleni) {
                continue;
            }

            $transakcija = Transakcija::firstOrCreate(
                [
                    'zaposleni_id' => $zaposleni->id,
                    'datum' => $podaci['datum']->toDateTimeString(),
                    'tip' => $podaci['tip'],
                ],
                [
                    'status' => $podaci['status'],
                    'razlog' => $podaci['razlog'],
                ],
            );

            foreach ($podaci['stavke'] as $stavka) {
                $magacin = $magacini->get($stavka['magacin']);
                $artikal = $roba->get($stavka['sifra']);

                if (! $magacin || ! $artikal) {
                    continue;
                }

                StavkaTransakcije::updateOrCreate(
                    [
                        'transakcija_id' => $transakcija->id,
                        'magacin_id' => $magacin->id,
                        'roba_id' => $artikal->id,
                    ],
                    [
                        'cena' => $stavka['cena'],
                        'kolicina' => $stavka['kolicina'],
                    ],
                );
            }
        }
    }
}
