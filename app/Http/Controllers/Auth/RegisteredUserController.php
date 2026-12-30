<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Zaposleni;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'ime' => ['required', 'string', 'max:100'],
            'prezime' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'lowercase', 'max:100', 'unique:'.Zaposleni::class],
            'uloga' => ['required', 'in:magacioner,apotekar,magistar_farmacije'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $zaposleni = Zaposleni::create([
            'ime' => $request->ime,
            'prezime' => $request->prezime,
            'username' => $request->username,
            'uloga' => $request->uloga,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($zaposleni));

        Auth::login($zaposleni);

        return redirect(route('dashboard', absolute: false));
    }
}
