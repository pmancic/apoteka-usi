<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Zaposleni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        $demoNalozi = Zaposleni::query()
            ->whereIn('username', ['mpetrovic', 'jjovanovic', 'nnikolic'])
            ->orderByRaw("CASE uloga WHEN 'magistar_farmacije' THEN 1 WHEN 'apotekar' THEN 2 WHEN 'magacioner' THEN 3 ELSE 4 END")
            ->get();

        return view('auth.login', [
            'demoNalozi' => $demoNalozi,
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
