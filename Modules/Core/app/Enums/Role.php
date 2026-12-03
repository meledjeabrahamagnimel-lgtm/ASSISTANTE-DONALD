<?php

namespace Modules\Core\Enums;

/**
 * Rôles d'accès. Le super administrateur gère la plateforme (connexions,
 * utilisateurs, sécurité) ; le propriétaire est l'utilisateur de Donalde.
 */
enum Role: string
{
    case SuperAdmin = 'super_admin';
    case Proprietaire = 'proprietaire';
    case Collaborateur = 'collaborateur';

    public function libelle(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super administrateur',
            self::Proprietaire => 'Propriétaire',
            self::Collaborateur => 'Collaborateur',
        };
    }
}
