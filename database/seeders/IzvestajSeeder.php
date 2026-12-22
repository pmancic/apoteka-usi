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
        $magistar = Zaposleni::query()
            ->where('uloga', 'magistar_farmacije')
            ->first();

        if (! $magistar) {
            return;
        }

        $izvestaji = [
            [
                'datum' => Carbon::now()->subDays(10)->setTime(17, 0),
                'tip' => 'prijem',
                'opis' => 'Nedeljni pregled prijema robe u Centralnom magacinu Beograd. Sve pošiljke su proverene i evidentirane bez odstupanja u količini.',
            ],
            [
                'datum' => Carbon::now()->subDays(6)->setTime(18, 30),
                'tip' => 'prodaja',
                'opis' => 'Povećana potražnja za analgeticima, sprejevima za nos i suplementima vitamina C tokom tekuće nedelje.',
            ],
            [
                'datum' => Carbon::now()->subDays(4)->setTime(15, 0),
                'tip' => 'rashod',
                'opis' => 'Izvršen otpis artikala sa isteklim rokom trajanja u magacinima Novi Sad i Niš. Preporučena je hitna dopuna artikala SUP-001 i SUP-002.',
            ],
        ];

        foreach ($izvestaji as $podaci) {
            Izvestaj::firstOrCreate(
                [
                    'zaposleni_id' => $magistar->id,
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
