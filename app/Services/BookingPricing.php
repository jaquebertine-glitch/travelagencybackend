<?php

namespace App\Services;

use App\Enums\Formula;
use App\Models\Activity;

/**
 * Calcule le prix côté serveur (le front n'est jamais source de vérité) :
 * - formule partagée : prix par personne × nombre de voyageurs ;
 * - formule privée   : prix du groupe, quel que soit le nombre de voyageurs.
 */
final class BookingPricing
{
    /** @return array{unit_price: ?float, total: ?float} */
    public function quote(Activity $activity, Formula $formula, int $travellers): array
    {
        if ($formula === Formula::Exclusive) {
            $unit = $activity->private_price;

            return [
                'unit_price' => $unit !== null ? (float) $unit : null,
                'total' => $unit !== null ? (float) $unit : null,
            ];
        }

        $unit = $activity->price;

        return [
            'unit_price' => $unit !== null ? (float) $unit : null,
            'total' => $unit !== null ? round((float) $unit * $travellers, 2) : null,
        ];
    }
}
