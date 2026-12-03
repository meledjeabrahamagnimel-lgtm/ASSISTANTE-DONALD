<?php

namespace Modules\Mobile\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Tiers\Models\Tiers;

/**
 * Fiche tiers pour le mobile. Les coordonnées bancaires ne sortent jamais :
 * seul un aperçu masqué est fourni.
 *
 * @mixin Tiers
 */
class TiersResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => ['code' => $this->type->value, 'libelle' => $this->type->libelle()],
            'nom' => $this->nomAffiche(),
            'raison_sociale' => $this->raison_sociale,
            'secteur' => $this->secteur,
            'ville' => $this->ville,
            'contact' => ['nom' => $this->contact_nom, 'fonction' => $this->contact_fonction],
            'telephone' => $this->telephone,
            'whatsapp' => $this->lienWhatsApp(),
            'email' => $this->email,
            'regime_fiscal' => $this->regimeFiscal(),
            'cloture_exercice' => $this->clotureExercice(),
            'actif' => $this->actif,
            'banque_masquee' => $this->when($request->routeIs('api.v1.tiers.show'), fn () => $this->coordonneesMasquees()),
            'missions' => MissionResource::collection($this->whenLoaded('missions')),
            'interactions' => $this->whenLoaded('interactions', fn () => $this->interactions->map(fn ($i): array => [
                'date' => $i->date?->toDateString(), 'nature' => Tiers::NATURES[$i->nature] ?? $i->nature, 'resume' => $i->resume, 'montant' => $i->montant,
            ])),
        ];
    }
}
