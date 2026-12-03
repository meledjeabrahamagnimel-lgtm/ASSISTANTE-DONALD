<?php

namespace Modules\Assistant\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $role
 * @property string $contenu
 * @property ?array<int, array<string, mixed>> $actions
 */
class Message extends Model
{
    protected $table = 'messages_donalde';

    protected $fillable = ['conversation_id', 'role', 'contenu', 'actions', 'jetons_entree', 'jetons_sortie'];

    protected function casts(): array
    {
        return ['actions' => 'array'];
    }

    /**
     * @return BelongsTo<Conversation, $this>
     */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }
}
