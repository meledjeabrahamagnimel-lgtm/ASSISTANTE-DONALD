<?php

return [
    'name' => 'Mobile',

    /*
    | Jetons des appareils : durée de vie, puis reconnexion obligatoire.
    */
    'jetons' => [
        'duree_jours' => (int) env('DONALDE_MOBILE_JETON_JOURS', 30),
        'max_par_utilisateur' => 5,
    ],

    /*
    | Fichiers APK : disque privé, jamais servis directement par le serveur web.
    */
    'apk' => [
        'disque' => env('DONALDE_APK_DISQUE', 'local'),
        'dossier' => 'application-mobile',
        'taille_max_mo' => (int) env('DONALDE_APK_TAILLE_MAX', 150),
    ],
];
