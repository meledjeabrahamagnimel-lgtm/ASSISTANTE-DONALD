<?php

namespace Modules\Finances\Models;

use Illuminate\Database\Eloquent\Model;

class LigneBudget extends Model
{
    protected $table = 'lignes_budget';

    protected $fillable = ['perimetre', 'annee', 'mois', 'sens', 'poste', 'montant_prevu'];

    protected function casts(): array
    {
        return ['montant_prevu' => 'integer', 'annee' => 'integer', 'mois' => 'integer'];
    }
}
