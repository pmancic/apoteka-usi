<?php

namespace Database\Seeders;

use App\Models\Izvestaj;
use App\Models\Zaposleni;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class IzvestajSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $zaposlenis = Zaposleni::all()->keyBy('username');

        if ($zaposlenis->isEmpty()) {
            return;
        }

        $izvestaji = [
            [
                'username' => 'nnikolic',
                'datum' => Carbon::now()->subDays(10)->setTime(17, 0),
                'tip' => 'prijem',
                'opis' => 'Nedeljni pregled prijema robe u Centralnom magacinu Beograd. Sve pošiljke su proverene i evidentirane bez odstupanja u količini.',
            ],
            [
                'username' => 'jjovanovic',
                'datum' => Carbon::now()->subDays(6)->setTime(18, 30),
                'tip' => 'prodaja',
                'opis' => 'Povećana potražnja za analgeticima, sprejevima za nos i suplementima vitamina C tokom tekuće nedelje.',
            ],
            [
                'username' => 'mpetrovic',
                'datum' => Carbon::now()->subDays(4)->setTime(15, 0),
                'tip' => 'rashod',
                'opis' => 'Izvršen otpis artikala sa isteklim rokom trajanja u magacinima Novi Sad i Niš. Preporučena je hitna dopuna artikala SUP-001 i SUP-002.',
            ],
            [
                'username' => 'astojanovic',
                'datum' => Carbon::now()->subDay()->setTime(19, 0),
                'tip' => 'prodaja',
                'opis' => 'Dnevni izveštaj prodaje za ogranak Niš. Ostvaren stabilan promet lekova na recept i medicinskih pomagala.',
            ],
        ];

        foreach ($izvestaji as $podaci) {
            $zaposleni = $zaposlenis->get($podaci['username']);
            if (! $zaposleni) {
                continue;
            }

            Izvestaj::firstOrCreate(
                [
                    'zaposleni_id' => $zaposleni->id,
                    'datum' => $podaci['datum']->toDateTimeString(),
                    'tip' => $podaci['tip'],
                ],
                [
                    'opis' => $podaci['opis'],
                ],
            );
        }
    }
}
