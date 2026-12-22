<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransakcijaStoreRequest;
use App\Models\Transakcija;
use App\Models\Zaposleni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransakcijaController extends Controller
{
    public function index(Request $request): View
    {
        $transakcijas = Transakcija::all();

        return view('transakcija.index', [
            'transakcijas' => $transakcijas,
        ]);
    }

    public function create(Request $request): View
    {
        $zaposlenis = Zaposleni::all();

        return view('transakcija.create', [
            'zaposlenis' => $zaposlenis,
        ]);
    }

    public function store(TransakcijaStoreRequest $request): RedirectResponse
    {
        $transakcija = Transakcija::create($request->validated());

        $request->session()->flash('transakcija.id', $transakcija->id);

        return redirect()->route('transakcijas.index');
    }

    public function show(Request $request, Transakcija $transakcija): View
    {
        return view('transakcija.show', [
            'transakcija' => $transakcija,
        ]);
    }
}
