<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IzvestajUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isMagistar() ?? false;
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
            'opis' => ['required', 'string'],
            'tip' => ['required', 'in:prijem,prodaja,rashod'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'datum.required' => 'Unesite datum izveštaja.',
            'tip.required' => 'Izaberite tip izveštaja.',
            'opis.required' => 'Unesite opis izveštaja.',
        ];
    }
}
