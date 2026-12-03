<?php

namespace Modules\Taches\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Core\Enums\Pole;
use Modules\Taches\Enums\Priorite;
use Modules\Taches\Enums\StatutTache;

class TacheRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'pole' => ['required', Rule::enum(Pole::class)],
            'priorite' => ['required', Rule::enum(Priorite::class)],
            'statut' => ['sometimes', Rule::enum(StatutTache::class)],
            'echeance_at' => ['nullable', 'date'],
            'interlocuteur' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['titre' => 'titre', 'pole' => 'pôle', 'priorite' => 'priorité', 'echeance_at' => 'échéance'];
    }
}
