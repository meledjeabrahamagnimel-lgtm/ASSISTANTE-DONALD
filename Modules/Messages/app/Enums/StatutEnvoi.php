<?php

namespace Modules\Messages\Enums;

enum StatutEnvoi: string
{
    case AValider = 'a_valider';
    case Valide = 'valide';
    case EnCours = 'en_cours';
    case Envoye = 'envoye';
    case Echec = 'echec';
    case Refuse = 'refuse';

    public function libelle(): string
    {
        return match ($this) {
            self::AValider => 'À valider',
            self::Valide => 'Validé, en attente d’envoi',
            self::EnCours => 'Envoi en cours',
            self::Envoye => 'Envoyé',
            self::Echec => 'Échec de l’envoi',
            self::Refuse => 'Refusé',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::AValider => 'b-or',
            self::Valide, self::EnCours => 'b-attention',
            self::Envoye => 'b-ok',
            self::Echec => 'b-alerte',
            self::Refuse => 'b-contour',
        };
    }

    /**
     * Statuts depuis lesquels l'utilisateur peut (re)lancer l'envoi depuis l'application.
     *
     * @return list<self>
     */
    public static function expediables(): array
    {
        return [self::AValider, self::Valide, self::Echec];
    }
}
