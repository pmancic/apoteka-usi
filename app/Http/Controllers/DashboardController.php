<?php

namespace App\Http\Controllers;

use App\Models\Magacin;
use App\Models\MagacinRoba;
use App\Models\Roba;
use App\Models\StavkaTransakcije;
use App\Models\Transakcija;
use App\Models\Zaposleni;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        /** @var Zaposleni $user */
        $user = Auth::user();

        if ($user->isMagacioner()) {
            $porudzbineZaPrijem = Transakcija::query()
                ->with(['zaposleni', 'stavkaTransakcijes.magacin'])
                ->where('tip', 'porudzbina')
                ->where('status', 'odobreno')
                ->latest('datum')
                ->get();

            $magacini = Magacin::query()
                ->withCount('magacinRobas')
                ->orderBy('naziv')
                ->get();

            return view('dashboards.magacioner', [
                'porudzbineZaPrijem' => $porudzbineZaPrijem,
                'magacini' => $magacini,
            ]);
        }

        if ($user->isApotekar()) {
            $mojeTransakcije = Transakcija::query()
                ->with('stavkaTransakcijes')
                ->where('zaposleni_id', $user->id)
                ->latest('datum')
                ->limit(6)
                ->get();

            $mojiZahtevi = Transakcija::query()
                ->with('stavkaTransakcijes.magacin')
                ->where('zaposleni_id', $user->id)
                ->where('tip', 'porudzbina')
                ->whereIn('status', ['na_cekanju', 'odobreno', 'odbijeno'])
                ->latest('datum')
                ->get();

            return view('dashboards.apotekar', [
                'mojeTransakcije' => $mojeTransakcije,
                'mojiZahtevi' => $mojiZahtevi,
            ]);
        }

        $pocetakMeseca = now()->startOfMonth();

        $zahteviZaPotvrdu = Transakcija::query()
            ->with(['zaposleni', 'stavkaTransakcijes.magacin'])
            ->where('tip', 'porudzbina')
            ->where('status', 'na_cekanju')
            ->latest('datum')
            ->get();

        $ukupnoArtikala = Roba::count();
        $ukupnoMagacina = Magacin::count();
        $aktivniZahtevi = Transakcija::query()
            ->where('tip', 'porudzbina')
            ->where('status', 'na_cekanju')
            ->count();
        $aktivnePorudzbine = Transakcija::query()
            ->where('tip', 'porudzbina')
            ->where('status', 'odobreno')
            ->count();

        $prodajaMesec = (float) StavkaTransakcije::query()
            ->whereHas('transakcija', function ($query) use ($pocetakMeseca) {
                $query->where('tip', 'prodaja')->where('datum', '>=', $pocetakMeseca);
            })
            ->selectRaw('COALESCE(SUM(cena * kolicina), 0) as ukupno')
            ->value('ukupno');

        $rashodMesec = (float) StavkaTransakcije::query()
            ->whereHas('transakcija', function ($query) use ($pocetakMeseca) {
                $query->where('tip', 'rashod')->where('datum', '>=', $pocetakMeseca);
            })
            ->selectRaw('COALESCE(SUM(cena * kolicina), 0) as ukupno')
            ->value('ukupno');

        $niskeZalihe = MagacinRoba::query()
            ->with(['magacin', 'roba'])
            ->whereHas('roba', function ($query) {
                $query->whereColumn('magacin_robas.kolicina', '<=', 'robas.min_kolicina');
            })
            ->orderBy('kolicina')
            ->limit(8)
            ->get();

        $rizicanRok = Roba::query()
            ->whereNotNull('rok_trajanja')
            ->where('rok_trajanja', '<=', now()->addDays(45)->toDateString())
            ->withSum('magacinRobas', 'kolicina')
            ->orderBy('rok_trajanja')
            ->limit(8)
            ->get();

        $poslednjeTransakcije = Transakcija::query()
            ->with(['zaposleni', 'stavkaTransakcijes'])
            ->latest('datum')
            ->limit(6)
            ->get();

        return view('welcome', [
            'ukupnoArtikala' => $ukupnoArtikala,
            'ukupnoMagacina' => $ukupnoMagacina,
            'aktivniZahtevi' => $aktivniZahtevi,
            'zahteviZaPotvrdu' => $zahteviZaPotvrdu,
            'aktivnePorudzbine' => $aktivnePorudzbine,
            'prodajaMesec' => $prodajaMesec,
            'rashodMesec' => $rashodMesec,
            'niskeZalihe' => $niskeZalihe,
            'rizicanRok' => $rizicanRok,
            'poslednjeTransakcije' => $poslednjeTransakcije,
        ]);
    }
}
