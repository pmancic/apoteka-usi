<?php

namespace Database\Seeders;

use App\Models\Magacin;
use App\Models\MagacinRoba;
use App\Models\Roba;
use Illuminate\Database\Seeder;

class MagacinRobaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $magacini = Magacin::all()->keyBy('naziv');
        $roba = Roba::all()->keyBy('sifra');

        if ($magacini->isEmpty() || $roba->isEmpty()) {
            return;
        }

        $zalihe = [
            'Centralni magacin Beograd' => [
                'LEK-001' => 120,
                'LEK-002' => 200,
                'LEK-003' => 85,
                'LEK-004' => 45,
                'LEK-005' => 60,
                'LEK-006' => 95,
                'SUP-001' => 150,
                'SUP-002' => 110,
                'SUP-003' => 70,
                'SUP-004' => 40,
                'KOZ-001' => 65,
                'POM-001' => 30,
            ],
            'Magacin Novi Sad' => [
                'LEK-001' => 55,
                'LEK-002' => 90,
                'LEK-003' => 40,
                'LEK-005' => 25,
                'SUP-001' => 80,
                'SUP-002' => 0,
                'SUP-003' => 35,
                'KOZ-001' => 28,
            ],
            'Apoteka Niš — Magacin' => [
                'LEK-001' => 30,
                'LEK-002' => 60,
                'LEK-004' => 15,
                'LEK-006' => 42,
                'SUP-001' => 0,
                'SUP-004' => 18,
                'POM-001' => 12,
            ],
        ];

        foreach ($zalihe as $nazivMagacina => $artikli) {
            $magacin = $magacini->get($nazivMagacina);
            if (! $magacin) {
                continue;
            }

            foreach ($artikli as $sifra => $kolicina) {
                $artikal = $roba->get($sifra);
                if (! $artikal) {
                    continue;
                }

                MagacinRoba::updateOrCreate(
                    [
                        'magacin_id' => $magacin->id,
                        'roba_id' => $artikal->id,
                    ],
                    [
                        'kolicina' => $kolicina,
                    ],
                );
            }
        }
    }
}
