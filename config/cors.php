<?php

return [
    'paths' => ['api/*'],

    'allowed_methods' => ['POST', 'OPTIONS'],

    'allowed_origins' => array_values(array_filter([
        env('FRONTEND_URL', 'https://centrodeojosquilmes.com.ar'),
        env('FRONTEND_WWW_URL', 'https://www.centrodeojosquilmes.com.ar'),
        env('LOCAL_FRONTEND_URL', 'http://localhost:5173'),
    ])),

    'allowed_origins_patterns' => [],

    'allowed_headers' => [
        'Content-Type',
        'Accept',
        'Authorization',
        'X-Requested-With',
    ],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,
];
