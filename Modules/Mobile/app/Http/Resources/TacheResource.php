<?php

namespace Modules\Mobile\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Taches\Models\Tache;

/**
 * @mixin Tache
 */
class TacheResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'description' => $this->description,
            'pole' => ['code' => $this->pole->value, 'libelle' => $this->pole->libelle()],
            'priorite' => $this->priorite->value,
            'statut' => ['code' => $this->statut->value, 'libelle' => $this->statut->libelle()],
            'echeance' => $this->echeance_at?->toIso8601String(),
            'en_retard' => $this->estEnRetard(),
            'interlocuteur' => $this->interlocuteur,
            'reports' => $this->reports,
            'terminee_le' => $this->terminee_at?->toIso8601String(),
        ];
    }
}
