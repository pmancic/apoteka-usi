<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransakcijaStoreRequest extends FormRequest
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
            'zaposleni_id' => ['required', 'integer', 'exists:zaposlenis,id'],
            'datum' => ['required'],
            'tip' => ['required', 'in:prijem,prodaja,rashod'],
            'razlog' => ['nullable', 'string'],
        ];
    }
}
