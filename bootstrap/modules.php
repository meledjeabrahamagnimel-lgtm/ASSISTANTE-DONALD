<?php

/*
| Chargeur de secours des modules (Modules/*).
|
| Normalement, Composer charge les classes des modules grâce au plugin
| wikimedia/composer-merge-plugin. Si l'autoload a été généré sans ce plugin
| (plugin non autorisé, `composer dump-autoload` oublié après un nouveau
| module…), les classes « Modules\… » restent introuvables. Ce chargeur prend
| alors le relais, en suivant la même correspondance que les composer.json
| des modules ; il n'intervient jamais quand Composer trouve la classe.
*/
spl_autoload_register(function (string $classe): void {
    if (! str_starts_with($classe, 'Modules\\')) {
        return;
    }

    $parties = explode('\\', substr($classe, 8));
    $module = array_shift($parties);
    $racine = dirname(__DIR__).'/Modules/'.$module;

    $dossier = match (true) {
        ($parties[0] ?? '') === 'Database' && ($parties[1] ?? '') === 'Factories' => '/database/factories',
        ($parties[0] ?? '') === 'Database' && ($parties[1] ?? '') === 'Seeders' => '/database/seeders',
        ($parties[0] ?? '') === 'Tests' => '/tests',
        default => '/app',
    };
    $reste = match ($dossier) {
        '/database/factories', '/database/seeders' => array_slice($parties, 2),
        '/tests' => array_slice($parties, 1),
        default => $parties,
    };

    $fichier = $racine.$dossier.'/'.implode('/', $reste).'.php';
    if ($module !== '' && is_file($fichier)) {
        require $fichier;
    }
});
