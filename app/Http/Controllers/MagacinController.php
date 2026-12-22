<?php

namespace App\Http\Controllers;

use App\Models\Magacin;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MagacinController extends Controller
{
    public function index(Request $request): View
    {
        $magacins = Magacin::all();

        return view('magacin.index', [
            'magacins' => $magacins,
        ]);
    }

    public function show(Request $request, Magacin $magacin): View
    {
        return view('magacin.show', [
            'magacin' => $magacin,
        ]);
    }
}
