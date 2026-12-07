<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class AdminBookingResource extends BookingResource
{
    public function toArray(Request $request): array
    {
        return array_merge(['id' => $this->id], parent::toArray($request), [
            'locale' => $this->locale,
            'admin_note' => $this->admin_note,
            'confirmed_at' => $this->confirmed_at?->toIso8601String(),
            'cancelled_at' => $this->cancelled_at?->toIso8601String(),
            'ip' => $this->ip,
            'updated_at' => $this->updated_at?->toIso8601String(),
        ]);
    }
}
