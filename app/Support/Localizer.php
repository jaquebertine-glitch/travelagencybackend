<?php

namespace App\Support;

/**
 * Les textes sont stockés sous la forme {"fr": "...", "en": "..."}.
 * Cette classe renvoie la langue demandée, y compris dans les tableaux imbriqués
 * (listes, étapes, informations clés…).
 */
final class Localizer
{
    public static function localize(mixed $value, ?string $locale = null): mixed
    {
        if (! is_array($value)) {
            return $value;
        }

        // ?lang=all : on garde les deux langues
        if (request()->attributes->get('raw_texts') === true) {
            return $value;
        }

        $locale ??= app()->getLocale();

        if (self::isText($value)) {
            return $value[$locale] ?? $value['fr'] ?? '';
        }

        return array_map(fn ($item) => self::localize($item, $locale), $value);
    }

    private static function isText(array $value): bool
    {
        $keys = array_keys($value);
        sort($keys);

        return $keys === ['en', 'fr'];
    }
}
