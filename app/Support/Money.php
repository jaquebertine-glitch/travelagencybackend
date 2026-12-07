<?php

namespace App\Support;

/** Montants en euros : entier quand il n'y a pas de centimes (204 et non 204.0). */
final class Money
{
    public static function amount(mixed $value): int|float|null
    {
        if ($value === null) {
            return null;
        }

        $float = (float) $value;

        return floor($float) === $float ? (int) $float : $float;
    }
}
