<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Username -->
        <div>
            <x-input-label for="username" value="Korisničko ime" />
            <x-text-input id="username" class="block mt-1 w-full" type="text" name="username" :value="old('username')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Lozinka" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">Zapamti me</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-4">
            @if (Route::has('register'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('register') }}">
                    Registracija
                </a>
            @endif

            <x-primary-button class="ms-3">
                Prijavi se
            </x-primary-button>
        </div>
    </form>

    @if (isset($demoNalozi) && $demoNalozi->isNotEmpty())
        <div class="mt-6 pt-4 border-t border-gray-200">
            <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Test nalozi (lozinka: password)</p>
            <div class="space-y-1.5">
                @foreach ($demoNalozi as $nalog)
                    <button
                        type="button"
                        onclick="document.getElementById('username').value='{{ $nalog->username }}'; document.getElementById('password').value='password';"
                        class="w-full text-left px-3 py-2 text-xs rounded-md border border-gray-200 hover:bg-gray-50 flex items-center justify-between"
                    >
                        <span><strong>{{ $nalog->puno_ime }}</strong> ({{ $nalog->username }})</span>
                        <span class="text-gray-500">{{ $nalog->ulogaLabel() }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    @endif
</x-guest-layout>
