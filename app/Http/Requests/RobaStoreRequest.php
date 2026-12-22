<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RobaStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'sifra' => ['required', 'string', 'max:50', 'unique:robas,sifra'],
            'naziv' => ['required', 'string', 'max:150'],
            'opis' => ['nullable', 'string'],
        ];
    }
}
