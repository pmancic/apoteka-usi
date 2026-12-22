<?php

namespace Database\Seeders;

use App\Models\Roba;
use Illuminate\Database\Seeder;

class RobaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $artikli = [
            [
                'sifra' => 'LEK-001',
                'naziv' => 'Brufen 400mg',
                'opis' => 'Film tablete sa ibuprofenom za ublažavanje bolova i snižavanje povišene temperature. Pakovanje: 30 tableta.',
            ],
            [
                'sifra' => 'LEK-002',
                'naziv' => 'Paracetamol 500mg',
                'opis' => 'Analgetik i antipiretik za ublažavanje blagih do umerenih bolova i groznice. Pakovanje: 20 tableta.',
            ],
            [
                'sifra' => 'LEK-003',
                'naziv' => 'Aspirin Protect 100mg',
                'opis' => 'Gastrorezistentne tablete acetilsalicilne kiseline za prevenciju tromboze. Pakovanje: 28 tableta.',
            ],
            [
                'sifra' => 'LEK-004',
                'naziv' => 'Panklav 875mg/125mg',
                'opis' => 'Antibiotik širokog spektra na bazi amoksicilina i klavulanske kiseline. Izdaje se na recept.',
            ],
            [
                'sifra' => 'LEK-005',
                'naziv' => 'Olynth 0.1% sprej za nos',
                'opis' => 'Nazalni dekongestiv za brzo olakšanje zapušenog nosa. Bočica: 10 ml.',
            ],
            [
                'sifra' => 'LEK-006',
                'naziv' => 'Strepsils Med i Limun',
                'opis' => 'Pastile za ublažavanje bolova i iritacije grla. Pakovanje: 24 pastile.',
            ],
            [
                'sifra' => 'SUP-001',
                'naziv' => 'Vitamin C 1000mg',
                'opis' => 'Šumeće tablete za podršku imunom sistemu i smanjenje umora. Pakovanje: 20 tableta.',
            ],
            [
                'sifra' => 'SUP-002',
                'naziv' => 'Magnezijum Direkt 400mg',
                'opis' => 'Granule za direktnu primenu bez vode, doprinosi normalnoj funkciji mišića. Pakovanje: 20 kesica.',
            ],
            [
                'sifra' => 'SUP-003',
                'naziv' => 'Probiotik Forte',
                'opis' => 'Dijetetski suplement za obnovu i očuvanje crevne flore. Pakovanje: 10 kapsula.',
            ],
            [
                'sifra' => 'SUP-004',
                'naziv' => 'Omega-3 1000mg',
                'opis' => 'Meke kapsule ribljeg ulja bogate EPA i DHA masnim kiselinama. Pakovanje: 60 kapsula.',
            ],
            [
                'sifra' => 'KOZ-001',
                'naziv' => 'Pantenol krem 5%',
                'opis' => 'Krema za negu i regeneraciju suve, osetljive i iritirane kože. Tuba: 30 g.',
            ],
            [
                'sifra' => 'POM-001',
                'naziv' => 'Digitalni toplomer',
                'opis' => 'Brz i precizan digitalni termometar sa zvučnim signalom i memorijom poslednjeg merenja.',
            ],
        ];

        foreach ($artikli as $artikal) {
            Roba::firstOrCreate(
                ['sifra' => $artikal['sifra']],
                $artikal,
            );
        }
    }
}
