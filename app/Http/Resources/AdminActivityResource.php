<?php

namespace App\Http\Resources;

use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Version « brute » pour le back-office : textes dans les deux langues. */
class AdminActivityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type->value,
            'slug' => $this->slug,
            'name' => $this->name,
            'description' => $this->description,
            'place' => $this->place,
            'route' => $this->route,
            'tag' => $this->tag,
            'duration' => $this->duration,
            'kind' => $this->kind,
            'days' => $this->days,
            'image' => $this->image,
            'gallery' => $this->gallery,
            'price' => Money::amount($this->price),
            'private_price' => Money::amount($this->private_price),
            'price_note' => $this->price_note,
            'slots' => $this->slots,
            'facts' => $this->facts,
            'highlights' => $this->highlights,
            'stops' => $this->stops,
            'included' => $this->included,
            'excluded' => $this->excluded,
            'notes' => $this->notes,
            'bring' => $this->bring,
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,
            'primary_category' => $this->primaryCategorySlug(),
            'categories' => $this->categories->pluck('slug')->values()->all(),
            'bookings_count' => $this->whenCounted('bookings'),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
