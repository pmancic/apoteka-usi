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
                'cena' => 420.00,
                'rok_trajanja' => now()->addMonths(14)->toDateString(),
                'min_kolicina' => 20,
            ],
            [
                'sifra' => 'LEK-002',
                'naziv' => 'Paracetamol 500mg',
                'opis' => 'Analgetik i antipiretik za ublažavanje blagih do umerenih bolova i groznice. Pakovanje: 20 tableta.',
                'cena' => 240.00,
                'rok_trajanja' => now()->addMonths(18)->toDateString(),
                'min_kolicina' => 30,
            ],
            [
                'sifra' => 'LEK-003',
                'naziv' => 'Aspirin Protect 100mg',
                'opis' => 'Gastrorezistentne tablete acetilsalicilne kiseline za prevenciju tromboze. Pakovanje: 28 tableta.',
                'cena' => 390.00,
                'rok_trajanja' => now()->addMonths(10)->toDateString(),
                'min_kolicina' => 15,
            ],
            [
                'sifra' => 'LEK-004',
                'naziv' => 'Panklav 875mg/125mg',
                'opis' => 'Antibiotik širokog spektra na bazi amoksicilina i klavulanske kiseline. Izdaje se na recept.',
                'cena' => 860.00,
                'rok_trajanja' => now()->addDays(22)->toDateString(),
                'min_kolicina' => 20,
            ],
            [
                'sifra' => 'LEK-005',
                'naziv' => 'Olynth 0.1% sprej za nos',
                'opis' => 'Nazalni dekongestiv za brzo olakšanje zapušenog nosa. Bočica: 10 ml.',
                'cena' => 590.00,
                'rok_trajanja' => now()->addMonths(8)->toDateString(),
                'min_kolicina' => 15,
            ],
            [
                'sifra' => 'LEK-006',
                'naziv' => 'Strepsils Med i Limun',
                'opis' => 'Pastile za ublažavanje bolova i iritacije grla. Pakovanje: 24 pastile.',
                'cena' => 490.00,
                'rok_trajanja' => now()->addMonths(12)->toDateString(),
                'min_kolicina' => 15,
            ],
            [
                'sifra' => 'SUP-001',
                'naziv' => 'Vitamin C 1000mg',
                'opis' => 'Šumeće tablete za podršku imunom sistemu i smanjenje umora. Pakovanje: 20 tableta.',
                'cena' => 520.00,
                'rok_trajanja' => now()->addMonths(16)->toDateString(),
                'min_kolicina' => 20,
            ],
            [
                'sifra' => 'SUP-002',
                'naziv' => 'Magnezijum Direkt 400mg',
                'opis' => 'Granule za direktnu primenu bez vode, doprinosi normalnoj funkciji mišića. Pakovanje: 20 kesica.',
                'cena' => 680.00,
                'rok_trajanja' => now()->subDays(12)->toDateString(),
                'min_kolicina' => 15,
            ],
            [
                'sifra' => 'SUP-003',
                'naziv' => 'Probiotik Forte',
                'opis' => 'Dijetetski suplement za obnovu i očuvanje crevne flore. Pakovanje: 10 kapsula.',
                'cena' => 920.00,
                'rok_trajanja' => now()->addMonths(9)->toDateString(),
                'min_kolicina' => 10,
            ],
            [
                'sifra' => 'SUP-004',
                'naziv' => 'Omega-3 1000mg',
                'opis' => 'Meke kapsule ribljeg ulja bogate EPA i DHA masnim kiselinama. Pakovanje: 60 kapsula.',
                'cena' => 1150.00,
                'rok_trajanja' => now()->addMonths(11)->toDateString(),
                'min_kolicina' => 10,
            ],
            [
                'sifra' => 'KOZ-001',
                'naziv' => 'Pantenol krem 5%',
                'opis' => 'Krema za negu i regeneraciju suve, osetljive i iritirane kože. Tuba: 30 g.',
                'cena' => 540.00,
                'rok_trajanja' => now()->addDays(15)->toDateString(),
                'min_kolicina' => 10,
            ],
            [
                'sifra' => 'POM-001',
                'naziv' => 'Digitalni toplomer',
                'opis' => 'Brz i precizan digitalni termometar sa zvučnim signalom i memorijom poslednjeg merenja.',
                'cena' => 980.00,
                'rok_trajanja' => null,
                'min_kolicina' => 5,
            ],
        ];

        foreach ($artikli as $artikal) {
            Roba::updateOrCreate(
                ['sifra' => $artikal['sifra']],
                $artikal,
            );
        }
    }
}
