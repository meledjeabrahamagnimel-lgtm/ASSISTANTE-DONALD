<?php

namespace Modules\Mobile\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Mobile\Http\Middleware\AuthentifierJetonMobile;
use Modules\Mobile\Models\JetonMobile;

/**
 * @mixin JetonMobile
 */
class AppareilResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'appareil' => $this->appareil,
            'derniere_utilisation' => $this->derniere_utilisation_at?->toIso8601String(),
            'expire_le' => $this->expire_at->toIso8601String(),
            'actuel' => $request->attributes->get(AuthentifierJetonMobile::ATTRIBUT)?->id === $this->id,
        ];
    }
}
