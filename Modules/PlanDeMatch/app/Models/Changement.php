<?php

namespace Modules\PlanDeMatch\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Changement extends Model
{
    protected $table = 'historique_changements';

    protected $fillable = ['champ', 'ancienne_valeur', 'nouvelle_valeur', 'raison'];

    /**
     * @return MorphTo<Model, $this>
     */
    public function element(): MorphTo
    {
        return $this->morphTo();
    }
}
