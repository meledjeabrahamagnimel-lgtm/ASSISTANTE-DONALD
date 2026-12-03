<?php

return [
    'name' => 'Integrations',

    /*
    | WhatsApp Cloud API (Meta). Donalde ne répond qu'au numéro du propriétaire :
    | elle n'écrit jamais d'elle-même à un tiers (cahier §1, règle de prudence).
    */
    'whatsapp' => [
        'jeton' => env('WHATSAPP_TOKEN'),
        'numero_id' => env('WHATSAPP_PHONE_NUMBER_ID'),
        'jeton_verification' => env('WHATSAPP_VERIFY_TOKEN'),
        'secret_app' => env('WHATSAPP_APP_SECRET'),
        'proprietaire' => env('WHATSAPP_OWNER_NUMBER'),
        'version' => env('WHATSAPP_GRAPH_VERSION', 'v21.0'),
    ],

    /*
    | TaskFlow (outil de gestion du cabinet) : lecture seule, jeton Sanctum.
    */
    'taskflow' => [
        'url' => env('TASKFLOW_URL'),
        'jeton' => env('TASKFLOW_TOKEN'),
    ],
];
