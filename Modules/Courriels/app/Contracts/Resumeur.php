<?php

namespace Modules\Courriels\Contracts;

/**
 * Rédige les résumés des courriels. Le contenu d'un courriel est une donnée
 * externe : le résumeur n'a accès à aucun outil de l'application.
 */
interface Resumeur
{
    public function estDisponible(): bool;

    /**
     * Résumé d'un message, ou null si le moteur est indisponible.
     */
    public function resumer(string $expediteur, string $sujet, string $corps): ?string;

    /**
     * Synthèse des échanges avec un expéditeur, ou null si indisponible.
     *
     * @param  list<array{date: string, sujet: string, texte: string}>  $messages
     */
    public function synthetiser(string $expediteur, array $messages): ?string;
}
