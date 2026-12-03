<?php

namespace Modules\Mobile\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Agenda\Models\Evenement;

/**
 * @mixin Evenement
 */
class EvenementResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'pole' => ['code' => $this->pole->value, 'libelle' => $this->pole->libelle()],
            'debut' => $this->debut_at->toIso8601String(),
            'fin' => $this->finEffective()->toIso8601String(),
            'toute_journee' => $this->toute_journee,
            'lieu' => $this->lieu,
            'protege' => $this->creneau_protege,
        ];
    }
}
