<?php

namespace Modules\Administration\Models;

use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;

/**
 * Valeur de connexion saisie dans l'administration, chiffrée en base.
 *
 * @property int $id
 * @property string $cle
 * @property string $valeur
 * @property ?int $modifie_par
 */
#[Hidden(['valeur'])]
class ParametreConnexion extends Model
{
    protected $table = 'parametres_connexion';

    protected $fillable = ['cle', 'valeur', 'modifie_par'];

    protected function casts(): array
    {
        return ['valeur' => 'encrypted'];
    }
}
