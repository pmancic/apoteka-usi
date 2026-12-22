<?php

namespace App\Http\Controllers;

use App\Models\Magacin;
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
}
