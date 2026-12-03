<?php

return [
    'name' => 'Core',

    /*
    | Compte créé par le seeder sur une installation neuve (facultatif).
    */
    'proprietaire' => [
        'email' => env('DONALDE_PROPRIETAIRE_EMAIL'),
        'mot_de_passe' => env('DONALDE_PROPRIETAIRE_MOT_DE_PASSE'),
    ],

    /*
    | Chemins non standard : les robots qui sondent /admin, /api/v1, /wp-admin…
    | ne trouvent rien. À personnaliser par serveur dans .env.
    */
    'chemins' => [
        'administration' => trim((string) env('DONALDE_CHEMIN_ADMIN', 'console-dck'), '/'),
        'api' => trim((string) env('DONALDE_CHEMIN_API', 'passerelle'), '/'),
    ],

    /*
    | Sondes : au-delà de N requêtes vers des chemins piégés, l'adresse IP est
    | bloquée pendant la durée indiquée (minutes).
    */
    'sondes' => [
        'seuil' => (int) env('DONALDE_SONDES_SEUIL', 8),
        'blocage_minutes' => (int) env('DONALDE_SONDES_BLOCAGE', 60),
    ],
];
