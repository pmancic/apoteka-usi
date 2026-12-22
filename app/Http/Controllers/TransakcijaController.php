<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransakcijaStoreRequest;
use App\Models\Magacin;
use App\Models\MagacinRoba;
use App\Models\Roba;
use App\Models\StavkaTransakcije;
use App\Models\Transakcija;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransakcijaController extends Controller
{
    public function index(Request $request): View
    {
        $query = Transakcija::query()
            ->with(['zaposleni', 'stavkaTransakcijes.magacin'])
            ->latest('datum')
            ->latest('id');

        if ($request->filled('tip') && in_array($request->string('tip')->toString(), ['porudzbina', 'prijem', 'prodaja', 'rashod'], true)) {
            $query->where('tip', $request->string('tip')->toString());
        }

        if ($request->filled('status') && in_array($request->string('status')->toString(), ['zahtev', 'poruceno', 'primljeno', 'evidentirano'], true)) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('od')) {
            $query->whereDate('datum', '>=', $request->string('od')->toString());
        }

        if ($request->filled('do')) {
            $query->whereDate('datum', '<=', $request->string('do')->toString());
        }

        $transakcijas = $query->get();

        return view('transakcija.index', [
            'transakcijas' => $transakcijas,
            'filterTip' => $request->string('tip')->toString(),
            'filterStatus' => $request->string('status')->toString(),
            'filterOd' => $request->string('od')->toString(),
            'filterDo' => $request->string('do')->toString(),
        ]);
    }

    public function create(Request $request): View
    {
        $user = Auth::user();
        $dozvoljeniTipovi = $user->dozvoljeniTipoviTransakcija();
        $trazeniTip = $request->string('tip')->toString();

        $tip = in_array($trazeniTip, $dozvoljeniTipovi, true)
            ? $trazeniTip
            : ($dozvoljeniTipovi[0] ?? 'prodaja');

        $magacinId = $request->integer('magacin_id');

        if ($tip === 'prodaja' && $user->magacin_id) {
            $magacinId = (int) $user->magacin_id;
        }

        $magacin = $magacinId ? Magacin::find($magacinId) : null;

        if (! $magacin) {
            $magacini = Magacin::query()
                ->withCount('magacinRobas')
                ->orderBy('naziv')
                ->get();

            return view('transakcija.select-magacin', [
                'tip' => $tip,
                'dozvoljeniTipovi' => $dozvoljeniTipovi,
                'magacini' => $magacini,
            ]);
        }

        $zaliheZaMagacin = MagacinRoba::query()
            ->where('magacin_id', $magacin->id)
            ->pluck('kolicina', 'roba_id');

        if (in_array($tip, ['prodaja', 'rashod'], true)) {
            $robas = Roba::query()
                ->whereIn('id', $zaliheZaMagacin->keys())
                ->orderBy('naziv')
                ->get();
        } else {
            $robas = Roba::query()->orderBy('naziv')->get();
        }

        $robasData = $robas->mapWithKeys(fn (Roba $r) => [
            $r->id => [
                'id' => $r->id,
                'sifra' => $r->sifra,
                'naziv' => $r->naziv,
                'cena' => (float) $r->cena,
                'kolicina' => (int) ($zaliheZaMagacin->get($r->id, 0)),
                'rok_trajanja' => $r->rok_trajanja?->format('d.m.Y.'),
                'istekao_rok' => $r->istekaoRok(),
                'uskoro_istice' => $r->uskoroIstice(45),
                'min_kolicina' => (int) $r->min_kolicina,
            ],
        ]);

        return view('transakcija.create', [
            'tip' => $tip,
            'magacin' => $magacin,
            'robas' => $robas,
            'robasData' => $robasData,
            'zakljucanMagacin' => $tip === 'prodaja' && $user->magacin_id !== null,
            'isZahtev' => $tip === 'porudzbina' && $user->isApotekar(),
        ]);
    }

    public function store(TransakcijaStoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = Auth::user();
        $tip = $validated['tip'];

        $grupisaneStavke = [];
        foreach ($validated['stavke'] as $stavka) {
            $magacinId = ($tip === 'prodaja' && $user->magacin_id)
                ? (int) $user->magacin_id
                : (int) $stavka['magacin_id'];

            $key = $magacinId.'-'.$stavka['roba_id'];

            if (isset($grupisaneStavke[$key])) {
                $grupisaneStavke[$key]['kolicina'] += (int) $stavka['kolicina'];
                $grupisaneStavke[$key]['cena'] = (float) $stavka['cena'];
            } else {
                $grupisaneStavke[$key] = [
                    'magacin_id' => $magacinId,
                    'roba_id' => (int) $stavka['roba_id'],
                    'cena' => (float) $stavka['cena'],
                    'kolicina' => (int) $stavka['kolicina'],
                ];
            }
        }

        $status = match ($tip) {
            'porudzbina' => $user->isApotekar() ? 'zahtev' : 'poruceno',
            default => 'evidentirano',
        };

        $transakcija = DB::transaction(function () use ($validated, $user, $tip, $status, $grupisaneStavke) {
            $transakcija = Transakcija::create([
                'zaposleni_id' => $user->id,
                'datum' => $validated['datum'],
                'tip' => $tip,
                'status' => $status,
                'razlog' => $validated['razlog'] ?? null,
            ]);

            foreach ($grupisaneStavke as $stavka) {
                $stanje = MagacinRoba::query()
                    ->where('magacin_id', $stavka['magacin_id'])
                    ->where('roba_id', $stavka['roba_id'])
                    ->lockForUpdate()
                    ->first();

                if (in_array($tip, ['prodaja', 'rashod'], true)) {
                    $dostupno = (int) ($stanje?->kolicina ?? 0);

                    if ($dostupno < $stavka['kolicina']) {
                        $roba = Roba::find($stavka['roba_id']);
                        $magacin = Magacin::find($stavka['magacin_id']);
                        $nazivRobe = $roba?->naziv ?? 'Roba #'.$stavka['roba_id'];
                        $nazivMagacina = $magacin?->naziv ?? 'Magacin #'.$stavka['magacin_id'];

                        throw ValidationException::withMessages([
                            'stavke' => "Nema dovoljno robe \"{$nazivRobe}\" u magacinu \"{$nazivMagacina}\". Dostupno: {$dostupno} kom, traženo: {$stavka['kolicina']} kom.",
                        ]);
                    }

                    $stanje->decrement('kolicina', $stavka['kolicina']);
                } elseif ($tip === 'prijem') {
                    if ($stanje) {
                        $stanje->increment('kolicina', $stavka['kolicina']);
                    } else {
                        MagacinRoba::create([
                            'magacin_id' => $stavka['magacin_id'],
                            'roba_id' => $stavka['roba_id'],
                            'kolicina' => $stavka['kolicina'],
                        ]);
                    }
                }

                StavkaTransakcije::create([
                    'transakcija_id' => $transakcija->id,
                    'magacin_id' => $stavka['magacin_id'],
                    'roba_id' => $stavka['roba_id'],
                    'cena' => $stavka['cena'],
                    'kolicina' => $stavka['kolicina'],
                ]);
            }

            return $transakcija;
        });

        $request->session()->flash('transakcija.id', $transakcija->id);
        $request->session()->flash('transakcija.tip', $transakcija->tip);

        return redirect()->route('transakcijas.show', $transakcija);
    }

    public function show(Transakcija $transakcija): View
    {
        $transakcija->load(['zaposleni', 'stavkaTransakcijes.roba', 'stavkaTransakcijes.magacin']);

        return view('transakcija.show', [
            'transakcija' => $transakcija,
        ]);
    }

    public function potvrdiZahtev(Transakcija $transakcija): RedirectResponse
    {
        if ($transakcija->tip !== 'porudzbina' || $transakcija->status !== 'zahtev') {
            return redirect()->route('transakcijas.show', $transakcija)
                ->with('error', 'Samo zahtev za porudžbinu može biti potvrđen.');
        }

        $transakcija->update(['status' => 'poruceno']);

        return redirect()->route('transakcijas.show', $transakcija)
            ->with('success', "Zahtev #{$transakcija->id} je potvrđen i prebačen u status \"Poručeno\".");
    }

    public function primiPorudzbinu(Request $request, Transakcija $transakcija): RedirectResponse
    {
        if ($transakcija->tip !== 'porudzbina' || $transakcija->status !== 'poruceno') {
            return redirect()->route('transakcijas.show', $transakcija)
                ->with('error', 'Samo potvrđena porudžbina može biti primljena u magacin.');
        }

        $prijem = DB::transaction(function () use ($transakcija) {
            $transakcija->load('stavkaTransakcijes');

            $prijem = Transakcija::create([
                'zaposleni_id' => Auth::id(),
                'datum' => now(),
                'tip' => 'prijem',
                'status' => 'evidentirano',
                'razlog' => 'Prijem na osnovu porudžbine #'.$transakcija->id,
            ]);

            foreach ($transakcija->stavkaTransakcijes as $stavka) {
                $stanje = MagacinRoba::query()
                    ->where('magacin_id', $stavka->magacin_id)
                    ->where('roba_id', $stavka->roba_id)
                    ->lockForUpdate()
                    ->first();

                if ($stanje) {
                    $stanje->increment('kolicina', $stavka->kolicina);
                } else {
                    MagacinRoba::create([
                        'magacin_id' => $stavka->magacin_id,
                        'roba_id' => $stavka->roba_id,
                        'kolicina' => $stavka->kolicina,
                    ]);
                }

                StavkaTransakcije::create([
                    'transakcija_id' => $prijem->id,
                    'magacin_id' => $stavka->magacin_id,
                    'roba_id' => $stavka->roba_id,
                    'cena' => $stavka->cena,
                    'kolicina' => $stavka->kolicina,
                ]);
            }

            $transakcija->update(['status' => 'primljeno']);

            return $prijem;
        });

        $request->session()->flash('transakcija.id', $prijem->id);
        $request->session()->flash('transakcija.tip', $prijem->tip);

        return redirect()->route('transakcijas.show', $prijem)
            ->with('success', "Porudžbina #{$transakcija->id} je uspešno primljena i zalihe su ažurirane (prijem #{$prijem->id}).");
    }
}
