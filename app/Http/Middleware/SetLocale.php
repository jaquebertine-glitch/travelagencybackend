<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Langue des réponses : ?lang=fr|en, sinon en-tête X-Locale, sinon Accept-Language.
 * ?lang=all renvoie les textes dans les deux langues (clés fr et en).
 */
class SetLocale
{
    public const SUPPORTED = ['fr', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        // ?lang=all : textes bruts {"fr": …, "en": …} (le front choisit la langue lui-même)
        if ($request->query('lang') === 'all') {
            $request->attributes->set('raw_texts', true);
            app()->setLocale(config('app.locale'));

            return $next($request);
        }

        $locale = $request->query('lang')
            ?? $request->header('X-Locale')
            ?? $request->getPreferredLanguage(self::SUPPORTED);

        app()->setLocale(in_array($locale, self::SUPPORTED, true) ? $locale : config('app.locale'));

        return $next($request);
    }
}
