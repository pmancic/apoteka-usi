<?php

namespace App\Http\Controllers;

use App\Http\Requests\RobaStoreRequest;
use App\Http\Requests\RobaUpdateRequest;
use App\Models\Roba;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RobaController extends Controller
{
    public function index(Request $request): View
    {
        $query = Roba::query()
            ->with('magacinRobas')
            ->orderBy('naziv');

        $search = trim($request->string('q')->toString());
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('naziv', 'like', "%{$search}%")
                    ->orWhere('sifra', 'like', "%{$search}%");
            });
        }

        $filter = $request->string('filter')->toString();
        if ($filter === 'rok') {
            $query->whereNotNull('rok_trajanja')
                ->where('rok_trajanja', '<=', now()->addDays(45)->toDateString());
        }

        $robas = $query->get();

        if ($filter === 'nisko') {
            $robas = $robas->filter(fn (Roba $r) => $r->ukupnaKolicina() <= (int) $r->min_kolicina)->values();
        }

        return view('roba.index', [
            'robas' => $robas,
            'search' => $search,
            'filter' => $filter,
        ]);
    }

    public function create(): View
    {
        return view('roba.create');
    }

    public function store(RobaStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['min_kolicina'] = $data['min_kolicina'] ?? 10;

        $roba = Roba::create($data);

        return redirect()->route('robas.show', $roba)
            ->with('success', "Artikal \"{$roba->naziv}\" je uspešno dodat u katalog.");
    }

    public function show(Roba $roba): View
    {
        $roba->load(['magacinRobas.magacin']);

        return view('roba.show', [
            'roba' => $roba,
        ]);
    }

    public function edit(Roba $roba): View
    {
        return view('roba.edit', [
            'roba' => $roba,
        ]);
    }

    public function update(RobaUpdateRequest $request, Roba $roba): RedirectResponse
    {
        $data = $request->validated();
        $data['min_kolicina'] = $data['min_kolicina'] ?? 10;

        $roba->update($data);

        return redirect()->route('robas.show', $roba)
            ->with('success', "Artikal \"{$roba->naziv}\" je uspešno izmenjen.");
    }

    public function destroy(Roba $roba): RedirectResponse
    {
        if ($roba->stavkaTransakcijes()->exists()) {
            return redirect()->route('robas.show', $roba)
                ->with('error', "Artikal \"{$roba->naziv}\" ne može biti obrisan jer učestvuje u postojećim transakcijama.");
        }

        $roba->magacinRobas()->delete();
        $naziv = $roba->naziv;
        $roba->delete();

        return redirect()->route('robas.index')
            ->with('success', "Artikal \"{$naziv}\" je uspešno obrisan.");
    }
}
