<?php

namespace App\Http\Controllers;

use App\Http\Requests\IzvestajStoreRequest;
use App\Models\Izvestaj;
use App\Models\Zaposleni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IzvestajController extends Controller
{
    public function index(Request $request): View
    {
        $izvestajs = Izvestaj::all();

        return view('izvestaj.index', [
            'izvestajs' => $izvestajs,
        ]);
    }

    public function create(Request $request): View
    {
        $zaposlenis = Zaposleni::all();

        return view('izvestaj.create', [
            'zaposlenis' => $zaposlenis,
        ]);
    }

    public function store(IzvestajStoreRequest $request): RedirectResponse
    {
        $izvestaj = Izvestaj::create($request->validated());

        return redirect()->route('izvestajs.index');
    }

    public function show(Request $request, Izvestaj $izvestaj): View
    {
        return view('izvestaj.show', [
            'izvestaj' => $izvestaj,
        ]);
    }
}
