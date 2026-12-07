<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+().\s-]{6,30}$/'],
            'subject' => ['required', Rule::in(['info', 'booking', 'custom', 'other'])],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'locale' => ['nullable', Rule::in(['fr', 'en'])],
            'consent' => ['accepted'],
            // Champ piège : un humain ne le remplit jamais
            'website' => ['nullable', 'string'],
        ];
    }
}
