<?php

namespace App\Http\Requests;

use App\Models\Transakcija;
use App\Models\Zaposleni;
use Illuminate\Foundation\Http\FormRequest;

class TransakcijaUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        /** @var Zaposleni|null $user */
        $user = $this->user();
        /** @var Transakcija|null $transakcija */
        $transakcija = $this->route('transakcija');

        if (! $user || ! $transakcija) {
            return false;
        }

        return $transakcija->mozeIzmeniti($user);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        /** @var Transakcija|null $transakcija */
        $transakcija = $this->route('transakcija');
        $isRashod = $transakcija?->tip === 'rashod';

        return [
            'datum' => ['required', 'date'],
            'razlog' => [$isRashod ? 'required' : 'nullable', 'string'],
            'stavke' => ['required', 'array', 'min:1'],
            'stavke.*.magacin_id' => ['required', 'integer', 'exists:magacins,id'],
            'stavke.*.roba_id' => ['required', 'integer', 'exists:robas,id'],
            'stavke.*.cena' => ['required', 'numeric', 'min:0'],
            'stavke.*.kolicina' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'datum.required' => 'Unesite datum i vreme transakcije.',
            'razlog.required' => 'Razlog rashoda je obavezan.',
            'stavke.required' => 'Morate imati bar jednu stavku u transakciji.',
            'stavke.min' => 'Morate imati bar jednu stavku u transakciji.',
            'stavke.*.kolicina.min' => 'Količina mora biti najmanje 1.',
        ];
    }
}
