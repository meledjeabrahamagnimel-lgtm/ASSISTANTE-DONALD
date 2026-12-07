<?php

namespace Modules\Travaux\Enums;

enum StatutTravail: string
{
    case EnAttente = 'en_attente';
    case EnCours = 'en_cours';
    case Termine = 'termine';
    case Echec = 'echec';
    case Annule = 'annule';

    public function libelle(): string
    {
        return match ($this) {
            self::EnAttente => 'En attente',
            self::EnCours => 'En cours',
            self::Termine => 'Terminé',
            self::Echec => 'Échec',
            self::Annule => 'Annulé',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::EnAttente => 'b-contour',
            self::EnCours => 'b-or',
            self::Termine => 'b-ok',
            self::Echec => 'b-alerte',
            self::Annule => 'b-attention',
        };
    }

    public function estFini(): bool
    {
        return in_array($this, [self::Termine, self::Echec, self::Annule], true);
    }
}
