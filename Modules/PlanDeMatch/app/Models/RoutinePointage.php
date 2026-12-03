<?php

namespace Modules\PlanDeMatch\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Core\Casts\DateSimple;

class RoutinePointage extends Model
{
    protected $table = 'routine_pointages';

    protected $fillable = ['routine_id', 'jour', 'fait', 'action_reelle'];

    protected function casts(): array
    {
        return ['jour' => DateSimple::class, 'fait' => 'boolean', 'action_reelle' => 'boolean'];
    }

    /**
     * @return BelongsTo<Routine, $this>
     */
    public function routine(): BelongsTo
    {
        return $this->belongsTo(Routine::class);
    }
}
