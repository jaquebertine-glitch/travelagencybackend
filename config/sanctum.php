<?php

return [
    // Jetons d'API (back-office) : valables 7 jours
    'expiration' => (int) env('SANCTUM_EXPIRATION', 60 * 24 * 7),
    'token_prefix' => env('SANCTUM_TOKEN_PREFIX', ''),
    'stateful' => [],
    'guard' => [],
];
