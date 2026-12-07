<?php

namespace Modules\Reunions\Enums;

enum StatutReunion: string
{
    case EnCours = 'en_cours';
    case Redaction = 'redaction';
    case EnAttenteMoteur = 'attente_moteur';
    case Terminee = 'terminee';

    public function libelle(): string
    {
        return match ($this) {
            self::EnCours => 'En cours',
            self::Redaction => 'Compte rendu en rédaction',
            self::EnAttenteMoteur => 'Rapport en attente du moteur',
            self::Terminee => 'Compte rendu prêt',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::EnCours => 'b-or',
            self::Redaction => 'b-contour',
            self::EnAttenteMoteur => 'b-attention',
            self::Terminee => 'b-ok',
        };
    }
}
