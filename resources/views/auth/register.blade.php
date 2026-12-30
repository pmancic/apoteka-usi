<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Ime -->
        <div>
            <x-input-label for="ime" value="Ime" />
            <x-text-input id="ime" class="block mt-1 w-full" type="text" name="ime" :value="old('ime')" required autofocus autocomplete="given-name" />
            <x-input-error :messages="$errors->get('ime')" class="mt-2" />
        </div>

        <!-- Prezime -->
        <div class="mt-4">
            <x-input-label for="prezime" value="Prezime" />
            <x-text-input id="prezime" class="block mt-1 w-full" type="text" name="prezime" :value="old('prezime')" required autocomplete="family-name" />
            <x-input-error :messages="$errors->get('prezime')" class="mt-2" />
        </div>

        <!-- Username -->
        <div class="mt-4">
            <x-input-label for="username" value="Korisničko ime" />
            <x-text-input id="username" class="block mt-1 w-full" type="text" name="username" :value="old('username')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <!-- Uloga -->
        <div class="mt-4">
            <x-input-label for="uloga" value="Uloga" />
            <select id="uloga" name="uloga" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                <option value="apotekar" @selected(old('uloga') === 'apotekar')>Apotekar</option>
                <option value="magacioner" @selected(old('uloga') === 'magacioner')>Magacioner</option>
                <option value="magistar_farmacije" @selected(old('uloga') === 'magistar_farmacije')>Magistar farmacije</option>
            </select>
            <x-input-error :messages="$errors->get('uloga')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Lozinka" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Potvrdi lozinku" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                Već imate nalog?
            </a>

            <x-primary-button class="ms-4">
                Registruj se
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
