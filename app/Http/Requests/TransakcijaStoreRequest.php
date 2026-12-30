<?php

namespace App\Http\Requests;

use App\Models\Zaposleni;
use Illuminate\Foundation\Http\FormRequest;

class TransakcijaStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        /** @var Zaposleni|null $user */
        $user = $this->user();

        if (! $user) {
            return false;
        }

        $tip = $this->input('tip');

        if (! is_string($tip) || ! in_array($tip, ['porudzbina', 'prijem', 'prodaja', 'rashod'], true)) {
            return true;
        }

        return $user->mozeTipTransakcije($tip);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'datum' => ['required', 'date'],
            'tip' => ['required', 'in:porudzbina,prijem,prodaja,rashod'],
            'razlog' => ['required_if:tip,rashod', 'nullable', 'string'],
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
            'tip.required' => 'Izaberite tip transakcije.',
            'tip.in' => 'Izabrani tip transakcije nije validan.',
            'razlog.required_if' => 'Razlog rashoda je obavezan.',
            'stavke.required' => 'Morate dodati bar jednu stavku u transakciju.',
            'stavke.min' => 'Morate dodati bar jednu stavku u transakciju.',
            'stavke.*.magacin_id.required' => 'Izaberite magacin za svaku stavku.',
            'stavke.*.magacin_id.exists' => 'Izabrani magacin ne postoji.',
            'stavke.*.roba_id.required' => 'Izaberite robu za svaku stavku.',
            'stavke.*.roba_id.exists' => 'Izabrani artikal ne postoji.',
            'stavke.*.cena.required' => 'Unesite cenu za svaku stavku.',
            'stavke.*.cena.numeric' => 'Cena mora biti broj.',
            'stavke.*.cena.min' => 'Cena ne može biti negativna.',
            'stavke.*.kolicina.required' => 'Unesite količinu za svaku stavku.',
            'stavke.*.kolicina.integer' => 'Količina mora biti ceo broj.',
            'stavke.*.kolicina.min' => 'Količina mora biti najmanje 1.',
        ];
    }
}
