<?php

namespace Modules\Mobile\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Mobile\Models\VersionApplication;

/**
 * @mixin VersionApplication
 */
class VersionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'version' => $this->version,
            'code_version' => $this->code_version,
            'notes' => $this->notes,
            'obligatoire' => $this->obligatoire,
            'taille' => $this->taille,
            'sha256' => $this->sha256,
            'publiee_le' => $this->created_at?->toIso8601String(),
            'lien' => route('mobile.telecharger.fichier'),
        ];
    }
}
