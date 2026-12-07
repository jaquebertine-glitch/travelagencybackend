<?php

namespace App\Http\Resources;

use App\Support\Localizer as L;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'reference' => $this->reference,
            'status' => $this->status->value,
            'activity' => [
                'slug' => $this->activity->slug,
                'type' => $this->activity->type->value,
                'name' => L::localize($this->activity->name),
            ],
            'formula' => $this->formula->value,
            'travel_date' => $this->travel_date->toDateString(),
            'slot' => $this->slot,
            'travellers' => $this->travellers,
            'unit_price' => Money::amount($this->unit_price),
            'total' => Money::amount($this->total),
            'currency' => $this->currency,
            'customer' => [
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'phone' => $this->phone,
                'hotel' => $this->hotel,
            ],
            'notes' => $this->notes,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
