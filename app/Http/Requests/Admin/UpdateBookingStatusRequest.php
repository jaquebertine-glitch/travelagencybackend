<?php

namespace App\Http\Requests\Admin;

use App\Enums\BookingStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookingStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(BookingStatus::class)],
            'admin_note' => ['nullable', 'string', 'max:2000'],
            // Prévenir le client par e-mail (confirmation ou annulation)
            'notify' => ['nullable', 'boolean'],
        ];
    }
}
