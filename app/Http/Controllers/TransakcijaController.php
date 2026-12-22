<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransakcijaStoreRequest;
use App\Http\Requests\TransakcijaUpdateRequest;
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

        return view('transakcija.create', $this->pripremiPodatkeForme(
            $tip,
            $magacin,
            $tip === 'prodaja' && $user->magacin_id !== null,
            $tip === 'porudzbina' && $user->isApotekar(),
        ));
    }

    public function store(TransakcijaStoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = Auth::user();
        $tip = $validated['tip'];

        $grupisaneStavke = $this->grupisiStavke(
            $validated['stavke'],
            ($tip === 'prodaja' && $user->magacin_id) ? (int) $user->magacin_id : null,
        );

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

            $this->primeniStavke($transakcija, $grupisaneStavke);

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

    public function edit(Transakcija $transakcija): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user->mozeTipTransakcije($transakcija->tip)) {
            abort(403, 'Nemate dozvolu za izmenu ove transakcije.');
        }

        if ($transakcija->tip === 'porudzbina' && $transakcija->status === 'primljeno') {
            return redirect()->route('transakcijas.show', $transakcija)
                ->with('error', 'Primljena porudžbina ne može biti izmenjena.');
        }

        $transakcija->load('stavkaTransakcijes');
        $magacin = $transakcija->stavkaTransakcijes->first()?->magacin
            ?? ($user->magacin ?? Magacin::orderBy('naziv')->first());

        $podaci = $this->pripremiPodatkeForme(
            $transakcija->tip,
            $magacin,
            $transakcija->tip === 'prodaja' && $user->magacin_id !== null,
            $transakcija->tip === 'porudzbina' && $user->isApotekar(),
            $transakcija->stavkaTransakcijes->pluck('roba_id')->all(),
        );

        $podaci['transakcija'] = $transakcija;
        $podaci['postojeceStavke'] = $transakcija->stavkaTransakcijes->map(fn (StavkaTransakcije $s) => [
            'magacin_id' => $s->magacin_id,
            'roba_id' => $s->roba_id,
            'cena' => (float) $s->cena,
            'kolicina' => (int) $s->kolicina,
        ])->values()->all();

        return view('transakcija.edit', $podaci);
    }

    public function update(TransakcijaUpdateRequest $request, Transakcija $transakcija): RedirectResponse
    {
        if ($transakcija->tip === 'porudzbina' && $transakcija->status === 'primljeno') {
            return redirect()->route('transakcijas.show', $transakcija)
                ->with('error', 'Primljena porudžbina ne može biti izmenjena.');
        }

        $validated = $request->validated();
        $user = Auth::user();

        $grupisaneStavke = $this->grupisiStavke(
            $validated['stavke'],
            ($transakcija->tip === 'prodaja' && $user->magacin_id) ? (int) $user->magacin_id : null,
        );

        DB::transaction(function () use ($transakcija, $validated, $grupisaneStavke) {
            $transakcija->load('stavkaTransakcijes');

            $this->ponistiStanjeStavki($transakcija);
            $transakcija->stavkaTransakcijes()->delete();

            $transakcija->update([
                'datum' => $validated['datum'],
                'razlog' => $validated['razlog'] ?? null,
            ]);

            $this->primeniStavke($transakcija, $grupisaneStavke);
        });

        return redirect()->route('transakcijas.show', $transakcija)
            ->with('success', "Transakcija #{$transakcija->id} je uspešno izmenjena i zalihe su ažurirane.");
    }

    public function destroy(Transakcija $transakcija): RedirectResponse
    {
        $user = Auth::user();

        if (! $user->mozeTipTransakcije($transakcija->tip)) {
            abort(403, 'Nemate dozvolu za brisanje ove transakcije.');
        }

        if ($transakcija->tip === 'porudzbina' && $transakcija->status === 'primljeno') {
            return redirect()->route('transakcijas.show', $transakcija)
                ->with('error', 'Primljena porudžbina ne može biti obrisana.');
        }

        DB::transaction(function () use ($transakcija) {
            $transakcija->load('stavkaTransakcijes');
            $this->ponistiStanjeStavki($transakcija);
            $transakcija->stavkaTransakcijes()->delete();
            $transakcija->delete();
        });

        return redirect()->route('transakcijas.index')
            ->with('success', "Transakcija #{$transakcija->id} je obrisana i stanje zaliha je vraćeno.");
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

            $stavke = $transakcija->stavkaTransakcijes->map(fn (StavkaTransakcije $s) => [
                'magacin_id' => $s->magacin_id,
                'roba_id' => $s->roba_id,
                'cena' => (float) $s->cena,
                'kolicina' => (int) $s->kolicina,
            ])->all();

            $this->primeniStavke($prijem, $stavke);
            $transakcija->update(['status' => 'primljeno']);

            return $prijem;
        });

        $request->session()->flash('transakcija.id', $prijem->id);
        $request->session()->flash('transakcija.tip', $prijem->tip);

        return redirect()->route('transakcijas.show', $prijem)
            ->with('success', "Porudžbina #{$transakcija->id} je uspešno primljena i zalihe su ažurirane (prijem #{$prijem->id}).");
    }

    /**
     * @return array<string, mixed>
     */
    private function pripremiPodatkeForme(string $tip, Magacin $magacin, bool $zakljucanMagacin, bool $isZahtev, array $dodatneRobaIds = []): array
    {
        $zaliheZaMagacin = MagacinRoba::query()
            ->where('magacin_id', $magacin->id)
            ->pluck('kolicina', 'roba_id');

        if (in_array($tip, ['prodaja', 'rashod'], true)) {
            $robas = Roba::query()
                ->whereIn('id', $zaliheZaMagacin->keys()->merge($dodatneRobaIds)->unique()->values())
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

        return [
            'tip' => $tip,
            'magacin' => $magacin,
            'robas' => $robas,
            'robasData' => $robasData,
            'zakljucanMagacin' => $zakljucanMagacin,
            'isZahtev' => $isZahtev,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $stavke
     * @return array<int, array{magacin_id: int, roba_id: int, cena: float, kolicina: int}>
     */
    private function grupisiStavke(array $stavke, ?int $forcedMagacinId = null): array
    {
        $grupisane = [];

        foreach ($stavke as $stavka) {
            $magacinId = $forcedMagacinId ?? (int) $stavka['magacin_id'];
            $key = $magacinId.'-'.$stavka['roba_id'];

            if (isset($grupisane[$key])) {
                $grupisane[$key]['kolicina'] += (int) $stavka['kolicina'];
                $grupisane[$key]['cena'] = (float) $stavka['cena'];
            } else {
                $grupisane[$key] = [
                    'magacin_id' => $magacinId,
                    'roba_id' => (int) $stavka['roba_id'],
                    'cena' => (float) $stavka['cena'],
                    'kolicina' => (int) $stavka['kolicina'],
                ];
            }
        }

        return array_values($grupisane);
    }

    private function ponistiStanjeStavki(Transakcija $transakcija): void
    {
        $tip = $transakcija->tip;

        if (! in_array($tip, ['prijem', 'prodaja', 'rashod'], true)) {
            return;
        }

        foreach ($transakcija->stavkaTransakcijes as $stavka) {
            $stanje = MagacinRoba::query()
                ->where('magacin_id', $stavka->magacin_id)
                ->where('roba_id', $stavka->roba_id)
                ->lockForUpdate()
                ->first();

            if ($tip === 'prijem') {
                $dostupno = (int) ($stanje?->kolicina ?? 0);

                if ($dostupno < $stavka->kolicina) {
                    $nazivRobe = $stavka->roba?->naziv ?? 'Roba #'.$stavka->roba_id;
                    throw ValidationException::withMessages([
                        'stavke' => "Nije moguće poništiti ili umanjiti prijem za \"{$nazivRobe}\" jer je deo robe već prodat ili rashodovan (dostupno: {$dostupno} kom, u prijemu: {$stavka->kolicina} kom).",
                    ]);
                }

                $stanje->decrement('kolicina', $stavka->kolicina);
            } else {
                if ($stanje) {
                    $stanje->increment('kolicina', $stavka->kolicina);
                } else {
                    MagacinRoba::create([
                        'magacin_id' => $stavka->magacin_id,
                        'roba_id' => $stavka->roba_id,
                        'kolicina' => $stavka->kolicina,
                    ]);
                }
            }
        }
    }

    /**
     * @param  array<int, array{magacin_id: int, roba_id: int, cena: float, kolicina: int}>  $stavke
     */
    private function primeniStavke(Transakcija $transakcija, array $stavke): void
    {
        $tip = $transakcija->tip;

        foreach ($stavke as $stavka) {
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
    }
}
