<?php

namespace App\Http\Requests;

use App\Models\Zaposleni;
use Illuminate\Foundation\Http\FormRequest;

class MagacinUpdateRequest extends FormRequest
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
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'naziv' => ['required', 'string', 'max:150'],
            'adresa' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'naziv.required' => 'Unesite naziv magacina.',
            'adresa.required' => 'Unesite adresu magacina.',
        ];
    }
}
