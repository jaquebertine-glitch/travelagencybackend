<?php

namespace App\Http\Requests;

use App\Enums\Formula;
use App\Models\Activity;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'activity' => ['required', 'string', Rule::exists('activities', 'slug')->where('is_active', true)->whereNull('deleted_at')],
            'formula' => ['nullable', Rule::enum(Formula::class)],
            // Date du voyage à partir d'aujourd'hui (heure de Maurice)
            'travel_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.now()->toDateString()],
            'slot' => ['nullable', 'string', 'regex:/^\d{2}:\d{2}$/'],
            'travellers' => ['required', 'integer', 'min:1', 'max:'.config('lotus.max_travellers')],

            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+().\s-]{6,30}$/'],
            'hotel' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'locale' => ['nullable', Rule::in(['fr', 'en'])],
            'accept_terms' => ['accepted'],
        ];
    }

    /** Règles qui dépendent de l'activité choisie (formule privée, horaire). */
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $activity = Activity::active()->where('slug', $this->input('activity'))->first();

            if (! $activity) {
                return;
            }

            $formula = Formula::tryFrom((string) $this->input('formula', 'shared'));

            if ($formula === Formula::Exclusive && $activity->private_price === null) {
                $validator->errors()->add('formula', 'Cette activité n’a pas de formule privée.');
            }

            $slots = $activity->availableSlots();
            $slot = $this->input('slot');

            if ($slot !== null && $slots !== [] && ! in_array($slot, $slots, true)) {
                $validator->errors()->add('slot', 'Cet horaire n’est pas proposé pour cette activité.');
            }
        }];
    }
}
