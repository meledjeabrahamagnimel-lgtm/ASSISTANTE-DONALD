<?php

namespace Modules\Mobile\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Tiers\Models\Mission;

/**
 * @mixin Mission
 */
class MissionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'client' => $this->whenLoaded('tiers', fn () => ['id' => $this->tiers->id, 'nom' => $this->tiers->nomAffiche()]),
            'metier' => ['code' => $this->type->value, 'libelle' => $this->type->libelle()],
            'titre' => $this->titre(),
            'statut' => ['code' => $this->statut->value, 'libelle' => $this->statut->libelle()],
            'periodicite' => $this->periodicite->libelle(),
            'honoraires' => $this->honoraires,
            'prochaine_echeance' => $this->prochaine_echeance?->toDateString(),
            'objet_echeance' => $this->echeance_libelle,
            'en_retard' => $this->enRetard(),
            'responsable' => $this->whenLoaded('responsable', fn () => $this->responsable?->name),
        ];
    }
}
