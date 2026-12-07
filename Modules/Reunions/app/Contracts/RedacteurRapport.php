<?php

namespace Modules\Reunions\Contracts;

/**
 * Rédige le compte rendu d'une réunion. La transcription est une donnée
 * externe (n'importe qui peut parler pendant une réunion) : le rédacteur
 * n'a accès à aucun outil de l'application.
 */
interface RedacteurRapport
{
    public function estDisponible(): bool;

    /**
     * Notes détaillées sur une partie d'une longue transcription, ou null si indisponible.
     */
    public function resumerPartie(string $titre, string $extrait, int $numero, int $total): ?string;

    /**
     * Compte rendu structuré, ou null si le moteur est indisponible.
     *
     * @param  array{titre: string, date: string, duree: string, participants: ?string, pole: string}  $reunion
     * @return ?array{contexte: string, participants: list<string>, points: list<string>, decisions: list<string>, actions: list<array{qui: ?string, quoi: string, echeance: ?string}>, suspens: list<string>, prochaine_etape: ?string}
     */
    public function rediger(array $reunion, string $matiere, bool $notes): ?array;
}
