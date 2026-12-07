<?php

namespace App\Http\Resources;

use App\Support\Localizer as L;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Activité (excursion ou circuit) dans la langue demandée.
 * ?view=card renvoie une version allégée pour les listes.
 */
class ActivityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $light = $request->query('view') === 'card';

        return [
            'id' => $this->id,
            'type' => $this->type->value,
            'slug' => $this->slug,
            'name' => L::localize($this->name),
            'description' => L::localize($this->description),
            'place' => L::localize($this->place),
            'route' => L::localize($this->route),
            'tag' => L::localize($this->tag),
            'duration' => $this->duration,
            'kind' => $this->kind,
            'days' => $this->days,
            'image' => $this->image,
            'price' => Money::amount($this->price),
            'private_price' => Money::amount($this->private_price),
            'currency' => config('lotus.currency'),
            'price_note' => L::localize($this->price_note),
            'slots' => $this->availableSlots(),
            'category' => $this->primaryCategorySlug(),
            'categories' => $this->categories->pluck('slug')->values()->all(),
            'has_private' => $this->private_price !== null,

            $this->mergeWhen(! $light, [
                'gallery' => $this->gallery ?? [],
                'facts' => L::localize($this->facts ?? []),
                'highlights' => L::localize($this->highlights ?? []),
                'stops' => L::localize($this->stops ?? []),
                'included' => L::localize($this->included ?? []),
                'excluded' => L::localize($this->excluded ?? []),
                'notes' => L::localize($this->notes ?? []),
                'bring' => L::localize($this->bring ?? []),
            ]),
        ];
    }
}
