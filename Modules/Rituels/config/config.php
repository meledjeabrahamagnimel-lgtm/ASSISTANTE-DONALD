<?php

return [
    'name' => 'Rituels',

    /*
    | Canaux d'envoi des rituels. « database » alimente la cloche de l'application.
    | WhatsApp (modèles approuvés par Meta) s'ajoute en V2 via le module Integrations.
    */
    'canaux' => array_filter(explode(',', (string) env('DONALDE_CANAUX_RITUELS', 'database,mail'))),
];
