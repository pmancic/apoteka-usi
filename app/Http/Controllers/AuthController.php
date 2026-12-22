<?php

namespace App\Http\Controllers;

use App\Models\Zaposleni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $demoNalozi = Zaposleni::query()
            ->whereIn('username', ['mpetrovic', 'jjovanovic', 'nnikolic'])
            ->orderByRaw("CASE uloga WHEN 'magistar_farmacije' THEN 1 WHEN 'apotekar' THEN 2 WHEN 'magacioner' THEN 3 ELSE 4 END")
            ->get();

        return view('auth.login', [
            'demoNalozi' => $demoNalozi,
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Unesite korisničko ime.',
            'password.required' => 'Unesite lozinku.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Uspešno ste se prijavili kao '.Auth::user()->puno_ime.' ('.Auth::user()->ulogaLabel().').');
        }

        return back()->withErrors([
            'username' => 'Pogrešno korisničko ime ili lozinka.',
        ])->onlyInput('username');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Uspešno ste se odjavili sa sistema.');
    }
}
