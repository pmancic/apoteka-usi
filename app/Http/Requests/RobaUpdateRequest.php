<?php

namespace App\Http\Requests;

use App\Models\Zaposleni;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RobaUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        /** @var Zaposleni|null $user */
        $user = $this->user();

        return $user?->isMagistar() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $roba = $this->route('roba');

        return [
            'sifra' => ['required', 'string', 'max:50', Rule::unique('robas', 'sifra')->ignore($roba?->id)],
            'naziv' => ['required', 'string', 'max:150'],
            'opis' => ['nullable', 'string'],
            'cena' => ['required', 'numeric', 'min:0'],
            'rok_trajanja' => ['nullable', 'date'],
            'min_kolicina' => ['nullable', 'integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sifra.required' => 'Unesite šifru artikla.',
            'sifra.unique' => 'Artikal sa ovom šifrom već postoji.',
            'naziv.required' => 'Unesite naziv artikla.',
            'cena.required' => 'Unesite jediničnu cenu artikla.',
            'cena.numeric' => 'Cena mora biti broj.',
            'cena.min' => 'Cena ne može biti negativna.',
        ];
    }
}
