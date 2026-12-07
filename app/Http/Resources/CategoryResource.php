<?php

namespace App\Http\Resources;

use App\Support\Localizer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'label' => Localizer::localize($this->label),
            'sort_order' => $this->sort_order,
        ];
    }
}
