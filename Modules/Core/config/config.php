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
];
