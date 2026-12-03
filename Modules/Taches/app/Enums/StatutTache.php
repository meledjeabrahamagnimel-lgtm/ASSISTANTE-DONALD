<?php

namespace Modules\Taches\Enums;

enum StatutTache: string
{
    case AFaire = 'a_faire';
    case EnCours = 'en_cours';
    case EnAttente = 'en_attente';
    case Faite = 'faite';
    case Reportee = 'reportee';
    case Abandonnee = 'abandonnee';

    public function libelle(): string
    {
        return match ($this) {
            self::AFaire => 'À faire',
            self::EnCours => 'En cours',
            self::EnAttente => 'En attente',
            self::Faite => 'Faite',
            self::Reportee => 'Reportée',
            self::Abandonnee => 'Abandonnée',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Faite => 'b-ok',
            self::EnCours => 'b-or',
            self::EnAttente, self::Reportee => 'b-attention',
            self::Abandonnee => '',
            self::AFaire => 'b-contour',
        };
    }

    public function estOuverte(): bool
    {
        return in_array($this, [self::AFaire, self::EnCours, self::EnAttente, self::Reportee], true);
    }

    /**
     * @return list<string>
     */
    public static function ouvertes(): array
    {
        return [self::AFaire->value, self::EnCours->value, self::EnAttente->value, self::Reportee->value];
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $s) => [$s->value => $s->libelle()])->all();
    }
}
