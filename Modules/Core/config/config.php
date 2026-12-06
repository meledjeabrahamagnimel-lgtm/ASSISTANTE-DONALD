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
    | Accès initiaux lus dans .env quand scripts/acces.env est absent.
    | Les comptes manquants sont créés à chaque « php artisan migrate ».
    */
    'acces' => [
        'SUPERADMIN_NOM' => env('SUPERADMIN_NOM'),
        'SUPERADMIN_EMAIL' => env('SUPERADMIN_EMAIL'),
        'SUPERADMIN_MOT_DE_PASSE' => env('SUPERADMIN_MOT_DE_PASSE'),
        'ADMIN_NOM' => env('ADMIN_NOM'),
        'ADMIN_EMAIL' => env('ADMIN_EMAIL', env('DONALDE_PROPRIETAIRE_EMAIL')),
        'ADMIN_MOT_DE_PASSE' => env('ADMIN_MOT_DE_PASSE', env('DONALDE_PROPRIETAIRE_MOT_DE_PASSE')),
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
