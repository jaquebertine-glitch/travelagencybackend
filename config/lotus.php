<?php

return [
    // Reçoit les alertes de réservation et les messages du formulaire de contact
    'admin_email' => env('LOTUS_ADMIN_EMAIL', 'contact@lotusholidays.com'),

    'currency' => 'EUR',
    'max_travellers' => 12,
    'frontend_url' => env('FRONTEND_URL', 'http://localhost:4200'),

    // Horaires proposés quand une excursion n'en définit pas (selon la durée)
    'default_slots' => [
        'half' => ['09:00', '14:00'],
        'full' => ['08:30'],
    ],

    // Coordonnées publiques (page Contact du front)
    'contact' => [
        'address_lines' => ['Twenty-Foot Rd', 'Grand Baie 30513, Grand Baie', 'Mauritius 30525'],
        'map_query' => 'MU, Twenty-Foot Rd, Grand Baie 30513, Grand Baie, Mauritius, 30525',
        'map_link' => 'https://www.bing.com/maps/default.aspx?v=2&pc=FACEBK&mid=8100&where1=MU%2C%20Twenty-Foot%20Rd%2C%20Grand%20Baie%2030513%2C%20Grand%20Baie%2C%20Mauritius%2C%2030525&FORM=FBKPL1&mkt=fr-FR',
        'phone_display' => '+230 5919 1420',
        'phone_href' => 'tel:+23059191420',
        'email' => env('LOTUS_ADMIN_EMAIL', 'contact@lotusholidays.com'),
    ],
];
