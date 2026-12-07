<?php

/*
| Catalogue des connexions réglables depuis l'espace d'administration.
| Chaque champ correspond à une clé de configuration ; la valeur saisie est
| chiffrée en base et prime sur le fichier .env. Les secrets ne sont jamais
| réaffichés : seul « configuré » apparaît.
*/
return [
    'name' => 'Administration',

    /*
    | Coffre libre : clés supplémentaires nommées, chiffrées, lues par le code
    | via Coffre::lire('nom'). Elles ne surchargent jamais la configuration.
    */
    'coffre' => [
        'limite' => 100,
    ],

    'catalogue' => [
        'claude' => [
            'libelle' => 'Cerveau Claude (Anthropic)',
            'description' => 'Compréhension, rédaction, appels d’outils. Fixer un plafond de dépense dans la console Anthropic.',
            'icone' => 'donalde',
            'champs' => [
                'assistant.claude.cle_api' => ['libelle' => 'Clé API', 'secret' => true],
                'assistant.claude.modele' => ['libelle' => 'Modèle', 'secret' => false],
            ],
        ],
        'agent' => [
            'libelle' => 'Donald en mode agent (travaux longs)',
            'description' => 'Claude Managed Agents, avec la clé Claude ci-dessus : analyses de gros fichiers, rapports Word, Excel, PowerPoint, PDF, recherche web. Facturé à l’usage (jetons du modèle, 0,08 $ par heure de session active, 10 $ pour 1 000 recherches web). Saisir oui ou non pour les interrupteurs.',
            'icone' => 'dossier',
            'champs' => [
                'travaux.agent.actif' => ['libelle' => 'Agent actif (oui / non)', 'secret' => false],
                'travaux.agent.recherche_web' => ['libelle' => 'Recherche web (oui / non)', 'secret' => false],
                'travaux.agent.duree_max_minutes' => ['libelle' => 'Durée maximale d’un travail (minutes)', 'secret' => false],
                'travaux.agent.budget_usd' => ['libelle' => 'Plafond de dépense par travail (dollars, 0 = sans plafond)', 'secret' => false],
            ],
        ],
        'voix' => [
            'libelle' => 'Voix de Donald (ElevenLabs)',
            'description' => 'Voix clonée, avec l’accord écrit de la personne enregistrée.',
            'icone' => 'son',
            'champs' => [
                'assistant.voix.cle_api' => ['libelle' => 'Clé API', 'secret' => true],
                'assistant.voix.voix_id' => ['libelle' => 'Identifiant de la voix', 'secret' => false],
            ],
        ],
        'google' => [
            'libelle' => 'Google Agenda',
            'description' => 'Un calendrier par pôle, synchronisé.',
            'icone' => 'agenda',
            'champs' => [
                'agenda.google.client_id' => ['libelle' => 'Client ID', 'secret' => false],
                'agenda.google.client_secret' => ['libelle' => 'Client secret', 'secret' => true],
                'agenda.google.refresh_token' => ['libelle' => 'Refresh token', 'secret' => true],
            ],
        ],
        'whatsapp' => [
            'libelle' => 'WhatsApp (numéro API de Donald)',
            'description' => 'Numéro WhatsApp Cloud API de Donald ; le propriétaire lui écrit depuis son WhatsApp habituel.',
            'icone' => 'message',
            'champs' => [
                'integrations.whatsapp.jeton' => ['libelle' => 'Jeton d’accès', 'secret' => true],
                'integrations.whatsapp.numero_id' => ['libelle' => 'Phone number ID', 'secret' => false],
                'integrations.whatsapp.secret_app' => ['libelle' => 'Secret de l’application Meta', 'secret' => true],
                'integrations.whatsapp.jeton_verification' => ['libelle' => 'Jeton de vérification du webhook', 'secret' => true],
                'integrations.whatsapp.proprietaire' => ['libelle' => 'Numéro WhatsApp du propriétaire (international, ex. 2250700000000)', 'secret' => false],
                'integrations.whatsapp.modele_rituel' => ['libelle' => 'Modèle approuvé pour les rituels (nom)', 'secret' => false],
            ],
        ],
        'taskflow' => [
            'libelle' => 'TaskFlow',
            'description' => 'Tâches et dossiers du cabinet, lecture seule.',
            'icone' => 'applications',
            'champs' => [
                'integrations.applications.taskflow.url' => ['libelle' => 'Adresse (https://…)', 'secret' => false],
                'integrations.applications.taskflow.jeton' => ['libelle' => 'Jeton Sanctum', 'secret' => true],
            ],
        ],
        'cellflow' => [
            'libelle' => 'CellFlow',
            'description' => 'Ventes et suivi commercial — à venir.',
            'icone' => 'applications',
            'champs' => [
                'integrations.applications.cellflow.url' => ['libelle' => 'Adresse (https://…)', 'secret' => false],
                'integrations.applications.cellflow.jeton' => ['libelle' => 'Jeton Sanctum', 'secret' => true],
            ],
        ],
        'rhflow' => [
            'libelle' => 'RHFlow',
            'description' => 'Ressources humaines — à venir.',
            'icone' => 'applications',
            'champs' => [
                'integrations.applications.rhflow.url' => ['libelle' => 'Adresse (https://…)', 'secret' => false],
                'integrations.applications.rhflow.jeton' => ['libelle' => 'Jeton Sanctum', 'secret' => true],
            ],
        ],
        'contaflow' => [
            'libelle' => 'ContaFlow',
            'description' => 'Comptabilité — à venir.',
            'icone' => 'applications',
            'champs' => [
                'integrations.applications.contaflow.url' => ['libelle' => 'Adresse (https://…)', 'secret' => false],
                'integrations.applications.contaflow.jeton' => ['libelle' => 'Jeton Sanctum', 'secret' => true],
            ],
        ],
        'orange_money' => [
            'libelle' => 'Orange Money',
            'description' => 'Paiements marchands (API Orange Developer). Aucun débit sans validation explicite de l’utilisateur.',
            'icone' => 'finances',
            'champs' => [
                'services.orange_money.client_id' => ['libelle' => 'Client ID', 'secret' => false],
                'services.orange_money.client_secret' => ['libelle' => 'Client secret', 'secret' => true],
                'services.orange_money.cle_marchand' => ['libelle' => 'Clé marchand', 'secret' => true],
            ],
        ],
        'mtn_momo' => [
            'libelle' => 'MTN MoMo',
            'description' => 'API MTN Mobile Money (collections et décaissements), validation humaine obligatoire.',
            'icone' => 'finances',
            'champs' => [
                'services.mtn_momo.cle_abonnement' => ['libelle' => 'Clé d’abonnement (Ocp-Apim)', 'secret' => true],
                'services.mtn_momo.utilisateur_api' => ['libelle' => 'Utilisateur API', 'secret' => false],
                'services.mtn_momo.cle_api' => ['libelle' => 'Clé API', 'secret' => true],
                'services.mtn_momo.environnement' => ['libelle' => 'Environnement (sandbox ou production)', 'secret' => false],
            ],
        ],
        'wave' => [
            'libelle' => 'Wave',
            'description' => 'API Wave Business : encaissements et vérification des paiements.',
            'icone' => 'finances',
            'champs' => [
                'services.wave.cle_api' => ['libelle' => 'Clé API', 'secret' => true],
                'services.wave.secret_webhook' => ['libelle' => 'Secret du webhook', 'secret' => true],
            ],
        ],
        'fcm' => [
            'libelle' => 'Notifications mobiles (Firebase)',
            'description' => 'Notifications push de l’application mobile Android.',
            'icone' => 'cloche',
            'champs' => [
                'services.fcm.projet_id' => ['libelle' => 'ID du projet Firebase', 'secret' => false],
                'services.fcm.compte_service' => ['libelle' => 'Compte de service (JSON)', 'secret' => true],
            ],
        ],
        'boite_mail' => [
            'libelle' => 'Boîte mail du propriétaire (IMAP)',
            'description' => 'Lecture seule : Donald relève les courriels toutes les 10 minutes et les résume, sans jamais envoyer, déplacer ni supprimer. Gmail ou Outlook : activer IMAP et saisir un « mot de passe d’application », pas le mot de passe habituel.',
            'icone' => 'mail',
            'champs' => [
                'courriels.imap.serveur' => ['libelle' => 'Serveur IMAP (ex. imap.gmail.com, outlook.office365.com)', 'secret' => false],
                'courriels.imap.port' => ['libelle' => 'Port (993, connexion chiffrée)', 'secret' => false],
                'courriels.imap.identifiant' => ['libelle' => 'Adresse e-mail (identifiant)', 'secret' => false],
                'courriels.imap.mot_de_passe' => ['libelle' => 'Mot de passe d’application', 'secret' => true],
                'courriels.imap.dossier' => ['libelle' => 'Dossier à lire (INBOX par défaut)', 'secret' => false],
            ],
        ],
        'mail' => [
            'libelle' => 'E-mail (SMTP)',
            'description' => 'Envoi des briefings, rapports, liens de réinitialisation et e-mails validés par le propriétaire.',
            'icone' => 'mail',
            'champs' => [
                'mail.mailers.smtp.host' => ['libelle' => 'Serveur SMTP', 'secret' => false],
                'mail.mailers.smtp.port' => ['libelle' => 'Port', 'secret' => false],
                'mail.mailers.smtp.username' => ['libelle' => 'Utilisateur', 'secret' => false],
                'mail.mailers.smtp.password' => ['libelle' => 'Mot de passe', 'secret' => true],
                'mail.from.address' => ['libelle' => 'Adresse d’expédition', 'secret' => false],
                'mail.from.name' => ['libelle' => 'Nom affiché comme expéditeur', 'secret' => false],
                'messages.repondre_a' => ['libelle' => 'Adresse de réponse (celle du propriétaire)', 'secret' => false],
            ],
        ],
    ],
];
