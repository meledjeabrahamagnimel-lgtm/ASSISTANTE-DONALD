<?php

namespace Modules\Reunions\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Un passage de la transcription : une phrase reconnue par le navigateur,
 * ou un morceau audio (environ 60 s) transcrit par le serveur.
 *
 * @property int $id
 * @property int $reunion_id
 * @property string $source
 * @property int $sequence
 * @property int $debut_seconde
 * @property ?int $duree_seconde
 * @property string $texte
 */
class SegmentReunion extends Model
{
    public const NAVIGATEUR = 'navigateur';

    public const SERVEUR = 'serveur';

    protected $table = 'segments_reunion';

    protected $fillable = ['reunion_id', 'source', 'sequence', 'debut_seconde', 'duree_seconde', 'texte'];

    protected function casts(): array
    {
        return ['sequence' => 'integer', 'debut_seconde' => 'integer', 'duree_seconde' => 'integer'];
    }

    /**
     * @return BelongsTo<Reunion, $this>
     */
    public function reunion(): BelongsTo
    {
        return $this->belongsTo(Reunion::class);
    }

    /**
     * Horodatage lisible depuis le début de la réunion (h:mm:ss).
     */
    public function horodatage(): string
    {
        return sprintf('%d:%02d:%02d', intdiv($this->debut_seconde, 3600), intdiv($this->debut_seconde % 3600, 60), $this->debut_seconde % 60);
    }
}
