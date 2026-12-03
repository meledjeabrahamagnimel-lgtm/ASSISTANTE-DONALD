<?php

namespace Modules\Core\Contracts;

use Modules\Core\Support\Outils;

/**
 * Un outil que le moteur Claude peut appeler (cahier §24 : « chaque action
 * est un outil ; Claude choisit, Laravel vérifie puis exécute ou met en
 * attente de validation »).
 *
 * Chaque module déclare ses outils dans le registre {@see Outils}.
 */
interface OutilDonalde
{
    /**
     * Nom technique (snake_case) transmis à Claude.
     */
    public function nom(): string;

    /**
     * Description en français : quand et comment utiliser l'outil.
     */
    public function description(): string;

    /**
     * Schéma JSON des paramètres.
     *
     * @return array<string, mixed>
     */
    public function schema(): array;

    /**
     * Exécute l'outil et renvoie un résultat sérialisable en JSON.
     *
     * @param  array<string, mixed>  $parametres
     * @return array<string, mixed>
     */
    public function executer(array $parametres): array;
}
