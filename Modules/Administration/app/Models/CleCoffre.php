<?php

namespace Modules\Administration\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Clé libre du coffre : nommée, chiffrée, jamais réaffichée.
 *
 * @property int $id
 * @property string $nom
 * @property ?string $description
 * @property string $valeur
 * @property ?string $apercu
 * @property ?int $modifie_par
 */
#[Hidden(['valeur'])]
class CleCoffre extends Model
{
    protected $table = 'coffre_cles';

    protected $fillable = ['nom', 'description', 'valeur', 'apercu', 'modifie_par'];

    /**
     * @return BelongsTo<User, $this>
     */
    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'modifie_par');
    }

    protected function casts(): array
    {
        return ['valeur' => 'encrypted'];
    }
}
