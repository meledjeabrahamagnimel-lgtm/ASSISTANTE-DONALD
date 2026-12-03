<?php

namespace Modules\Rituels\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Modules\Core\Casts\DateSimple;

/**
 * @property int $id
 * @property string $type
 * @property Carbon $jour
 * @property string $titre
 * @property ?string $introduction
 * @property list<array{cle: string, titre: string, lignes: list<string>, alerte: bool}> $rubriques
 * @property ?int $conversation_id
 */
class Rapport extends Model
{
    public const TYPES = [
        'briefing' => 'Briefing du matin',
        'relance' => 'Relance',
        'rapport' => 'Rapport du soir',
        'preparation' => 'Préparation du lendemain',
    ];

    protected $table = 'rapports';

    protected $fillable = ['type', 'jour', 'titre', 'introduction', 'rubriques', 'conversation_id'];

    protected function casts(): array
    {
        return ['jour' => DateSimple::class, 'rubriques' => 'array'];
    }

    public function enTexte(): string
    {
        $texte = $this->titre."\n\n".($this->introduction ? $this->introduction."\n\n" : '');
        foreach ($this->rubriques as $rubrique) {
            $texte .= mb_strtoupper($rubrique['titre'])."\n";
            foreach ($rubrique['lignes'] as $ligne) {
                $texte .= "- {$ligne}\n";
            }
            $texte .= "\n";
        }

        return trim($texte);
    }

    public function aDesAlertes(): bool
    {
        return collect($this->rubriques)->contains('alerte', true);
    }
}
