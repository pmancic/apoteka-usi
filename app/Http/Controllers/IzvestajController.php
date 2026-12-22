<?php

namespace App\Http\Controllers;

use App\Http\Requests\IzvestajStoreRequest;
use App\Http\Requests\IzvestajUpdateRequest;
use App\Models\Izvestaj;
use App\Models\Roba;
use App\Models\StavkaTransakcije;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class IzvestajController extends Controller
{
    public function index(Request $request): View
    {
        $od = $request->filled('od')
            ? Carbon::parse($request->string('od')->toString())->startOfDay()
            : now()->subDays(30)->startOfDay();
        $do = $request->filled('do')
            ? Carbon::parse($request->string('do')->toString())->endOfDay()
            : now()->endOfDay();

        $statistika = $this->izracunajStatistiku($od, $do);

        $izvestajs = Izvestaj::query()
            ->with('zaposleni')
            ->latest('datum')
            ->get();

        return view('izvestaj.index', [
            'izvestajs' => $izvestajs,
            'od' => $od->toDateString(),
            'do' => $do->toDateString(),
            'statistika' => $statistika,
        ]);
    }

    public function create(Request $request): View
    {
        $od = $request->filled('od')
            ? Carbon::parse($request->string('od')->toString())->startOfDay()
            : now()->subDays(30)->startOfDay();
        $do = $request->filled('do')
            ? Carbon::parse($request->string('do')->toString())->endOfDay()
            : now()->endOfDay();

        $statistika = $this->izracunajStatistiku($od, $do);

        return view('izvestaj.create', [
            'od' => $od->toDateString(),
            'do' => $do->toDateString(),
            'statistika' => $statistika,
        ]);
    }

    public function store(IzvestajStoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $izvestaj = Izvestaj::create([
            'zaposleni_id' => Auth::id(),
            'datum' => $validated['datum'],
            'opis' => $validated['opis'],
            'tip' => $validated['tip'],
        ]);

        return redirect()->route('izvestajs.show', $izvestaj)
            ->with('success', "Izveštaj #{$izvestaj->id} je uspešno kreiran.");
    }

    public function show(Izvestaj $izvestaj): View
    {
        $izvestaj->load('zaposleni');

        return view('izvestaj.show', [
            'izvestaj' => $izvestaj,
        ]);
    }

    public function edit(Izvestaj $izvestaj): View
    {
        return view('izvestaj.edit', [
            'izvestaj' => $izvestaj,
        ]);
    }

    public function update(IzvestajUpdateRequest $request, Izvestaj $izvestaj): RedirectResponse
    {
        $izvestaj->update($request->validated());

        return redirect()->route('izvestajs.show', $izvestaj)
            ->with('success', "Izveštaj #{$izvestaj->id} je uspešno izmenjen.");
    }

    public function destroy(Izvestaj $izvestaj): RedirectResponse
    {
        $id = $izvestaj->id;
        $izvestaj->delete();

        return redirect()->route('izvestajs.index')
            ->with('success', "Izveštaj #{$id} je uspešno obrisan.");
    }

    /**
     * @return array<string, mixed>
     */
    private function izracunajStatistiku(Carbon $od, Carbon $do): array
    {
        $sumByTip = fn (string $tip): float => (float) StavkaTransakcije::query()
            ->whereHas('transakcija', function ($q) use ($tip, $od, $do) {
                $q->where('tip', $tip)->whereBetween('datum', [$od, $do]);
            })
            ->selectRaw('COALESCE(SUM(cena * kolicina), 0) as ukupno')
            ->value('ukupno');

        $countByTip = fn (string $tip): int => (int) StavkaTransakcije::query()
            ->whereHas('transakcija', function ($q) use ($tip, $od, $do) {
                $q->where('tip', $tip)->whereBetween('datum', [$od, $do]);
            })
            ->sum('kolicina');

        $najprodavaniji = StavkaTransakcije::query()
            ->select('roba_id', DB::raw('SUM(kolicina) as ukupno_prodato'), DB::raw('SUM(cena * kolicina) as ukupni_prihod'))
            ->whereHas('transakcija', function ($q) use ($od, $do) {
                $q->where('tip', 'prodaja')->whereBetween('datum', [$od, $do]);
            })
            ->groupBy('roba_id')
            ->orderByDesc('ukupno_prodato')
            ->limit(10)
            ->get();

        $robaIds = $najprodavaniji->pluck('roba_id');
        $robe = Roba::query()
            ->whereIn('id', $robaIds)
            ->withSum('magacinRobas', 'kolicina')
            ->get()
            ->keyBy('id');

        $topArtikli = $najprodavaniji->map(function ($row) use ($robe) {
            $roba = $robe->get($row->roba_id);

            return [
                'roba' => $roba,
                'ukupno_prodato' => (int) $row->ukupno_prodato,
                'ukupni_prihod' => (float) $row->ukupni_prihod,
                'trenutno_stanje' => (int) ($roba?->magacin_robas_sum_kolicina ?? 0),
            ];
        });

        return [
            'prijem_vrednost' => $sumByTip('prijem'),
            'prijem_kolicina' => $countByTip('prijem'),
            'prodaja_vrednost' => $sumByTip('prodaja'),
            'prodaja_kolicina' => $countByTip('prodaja'),
            'rashod_vrednost' => $sumByTip('rashod'),
            'rashod_kolicina' => $countByTip('rashod'),
            'top_artikli' => $topArtikli,
        ];
    }
}
