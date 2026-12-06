<?php

return [
    'name' => 'Courriels',

    /*
    | Boîte mail du propriétaire, lue en IMAP (lecture seule : Donald ne
    | déplace, ne supprime et ne marque jamais un message comme lu).
    | Réglable depuis la console d'administration (catalogue « Boîte mail »).
    | Gmail / Outlook : activer IMAP et créer un mot de passe d'application.
    */
    'imap' => [
        'serveur' => env('COURRIELS_IMAP_SERVEUR'),
        'port' => env('COURRIELS_IMAP_PORT', 993),
        'identifiant' => env('COURRIELS_IMAP_IDENTIFIANT'),
        'mot_de_passe' => env('COURRIELS_IMAP_MOT_DE_PASSE'),
        'dossier' => env('COURRIELS_IMAP_DOSSIER', 'INBOX'),
        'delai' => (int) env('COURRIELS_IMAP_DELAI', 30),
    ],

    /*
    | Relève : premier passage limité aux N derniers jours, nombre maximal de
    | messages par relève et taille maximale lue par message (octets).
    */
    'releve' => [
        'premiers_jours' => 7,
        'maximum' => 100,
        'taille_max' => 2_000_000,
    ],
];
