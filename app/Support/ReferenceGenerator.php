<?php

namespace App\Support;

use App\Models\Booking;
use Illuminate\Support\Str;

/** Référence de réservation lisible, ex. LH-261204-AB12 */
final class ReferenceGenerator
{
    public function generate(): string
    {
        do {
            $reference = 'LH-'.now()->format('ymd').'-'.Str::upper(Str::random(4));
        } while (Booking::where('reference', $reference)->exists());

        return $reference;
    }
}
