<?php

return [
    // Provisional development defaults; replace through environment configuration when DWCC confirms official hours.
    'timezone' => env('APP_TIMEZONE', 'Asia/Manila'),
    'operating_hours' => [
        'opening' => env('RESERVATION_OPENING_TIME', '08:00'),
        'closing' => env('RESERVATION_CLOSING_TIME', '17:00'),
    ],
    'facility_notice_days' => [
        'minimum' => 4,
    ],
    'guidance' => [
        'facility' => 'Submit facility requests at least four business days in advance. Reservations further in advance are also accepted.',
        'institutional_priority' => 'Institutional Priority reservations may be scheduled on short notice, subject to facility availability and school operating hours.',
    ],
];
