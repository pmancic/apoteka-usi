<?php

namespace App\Http\Controllers;

use App\Http\Requests\MagacinStoreRequest;
use App\Http\Requests\MagacinUpdateRequest;
use App\Models\Magacin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MagacinController extends Controller
{
    public function index(): View
    {
        $magacins = Magacin::query()
            ->with(['magacinRobas.roba'])
            ->orderBy('naziv')
            ->get();

        return view('magacin.index', [
            'magacins' => $magacins,
        ]);
    }

    public function create(): View
    {
        return view('magacin.create');
    }

    public function store(MagacinStoreRequest $request): RedirectResponse
    {
        $magacin = Magacin::create($request->validated());

        return redirect()->route('magacins.show', $magacin)
            ->with('success', "Magacin \"{$magacin->naziv}\" je uspešno dodat.");
    }

    public function show(Request $request, Magacin $magacin): View
    {
        $search = trim($request->string('q')->toString());

        $magacin->load(['magacinRobas' => function ($query) use ($search) {
            $query->with('roba');

            if ($search !== '') {
                $query->whereHas('roba', function ($q) use ($search) {
                    $q->where('naziv', 'like', "%{$search}%")
                        ->orWhere('sifra', 'like', "%{$search}%");
                });
            }
        }]);

        return view('magacin.show', [
            'magacin' => $magacin,
            'search' => $search,
        ]);
    }

    public function edit(Magacin $magacin): View
    {
        return view('magacin.edit', [
            'magacin' => $magacin,
        ]);
    }

    public function update(MagacinUpdateRequest $request, Magacin $magacin): RedirectResponse
    {
        $magacin->update($request->validated());

        return redirect()->route('magacins.show', $magacin)
            ->with('success', "Magacin \"{$magacin->naziv}\" je uspešno izmenjen.");
    }

    public function destroy(Magacin $magacin): RedirectResponse
    {
        if ($magacin->stavkaTransakcijes()->exists() || $magacin->magacinRobas()->where('kolicina', '>', 0)->exists()) {
            return redirect()->route('magacins.show', $magacin)
                ->with('error', "Magacin \"{$magacin->naziv}\" ne može biti obrisan jer sadrži zalihe ili učestvuje u transakcijama.");
        }

        $magacin->magacinRobas()->delete();
        $naziv = $magacin->naziv;
        $magacin->delete();

        return redirect()->route('magacins.index')
            ->with('success', "Magacin \"{$naziv}\" je uspešno obrisan.");
    }
}
