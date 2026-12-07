<?php

namespace App\Http\Requests\Admin;

use App\Enums\ActivityType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';
        $activity = $this->route('activity');

        $rules = [
            'type' => [$required, Rule::enum(ActivityType::class)],
            'slug' => [$required, 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('activities', 'slug')->ignore($activity?->id)],
            'duration' => ['nullable', Rule::in(['half', 'full'])],
            'kind' => ['nullable', Rule::in(['terre', 'mer'])],
            'days' => ['nullable', 'integer', 'min:1', 'max:30'],
            'image' => ['nullable', 'string', 'max:500'],
            'gallery' => ['nullable', 'array', 'max:12'],
            'gallery.*' => ['string', 'max:500'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'private_price' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'slots' => ['nullable', 'array', 'max:10'],
            'slots.*' => ['regex:/^\d{2}:\d{2}$/'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['string', Rule::exists('categories', 'slug')],
            'primary_category' => ['nullable', 'string', Rule::exists('categories', 'slug')],
        ];

        // Textes bilingues obligatoires
        foreach (['name', 'description'] as $field) {
            $rules += $this->text($field, $required);
        }

        // Textes bilingues facultatifs
        foreach (['place', 'tag', 'price_note'] as $field) {
            $rules[$field] = ['nullable', 'array'];
            $rules["$field.fr"] = ["required_with:$field", 'string', 'max:500'];
            $rules["$field.en"] = ["required_with:$field", 'string', 'max:500'];
        }

        // Listes de textes bilingues
        foreach (['route', 'highlights', 'included', 'excluded', 'notes', 'bring'] as $field) {
            $rules[$field] = ['nullable', 'array', 'max:30'];
            $rules["$field.*.fr"] = ['required', 'string', 'max:1000'];
            $rules["$field.*.en"] = ['required', 'string', 'max:1000'];
        }

        // Informations clés : [{label:{fr,en}, value:{fr,en}}]
        $rules['facts'] = ['nullable', 'array', 'max:12'];
        foreach (['label', 'value'] as $part) {
            $rules["facts.*.$part.fr"] = ['required', 'string', 'max:500'];
            $rules["facts.*.$part.en"] = ['required', 'string', 'max:500'];
        }

        // Programme : [{title:{fr,en}, text:{fr,en}}]
        $rules['stops'] = ['nullable', 'array', 'max:30'];
        foreach (['title', 'text'] as $part) {
            $rules["stops.*.$part.fr"] = ['required', 'string', 'max:2000'];
            $rules["stops.*.$part.en"] = ['required', 'string', 'max:2000'];
        }

        return $rules;
    }

    private function text(string $field, string $required): array
    {
        return [
            $field => [$required, 'array'],
            "$field.fr" => [$required, 'string', 'max:5000'],
            "$field.en" => [$required, 'string', 'max:5000'],
        ];
    }
}
