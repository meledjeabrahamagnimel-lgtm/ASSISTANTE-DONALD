<?php

namespace Modules\Tiers\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Tiers\Enums\Periodicite;
use Modules\Tiers\Enums\StatutMission;
use Modules\Tiers\Enums\TypeMission;

class EnregistrerMission extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(TypeMission::class)],
            'intitule' => ['nullable', 'string', 'max:255'],
            'statut' => ['required', Rule::enum(StatutMission::class)],
            'exercice' => ['nullable', 'integer', 'between:2000,2100'],
            'periodicite' => ['required', Rule::enum(Periodicite::class)],
            'honoraires' => ['nullable', 'integer', 'min:0', 'max:9999999999'],
            'prochaine_echeance' => ['nullable', 'date'],
            'echeance_libelle' => ['nullable', 'string', 'max:255'],
            'responsable_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where('actif', true)],
            'debut' => ['nullable', 'date'],
            'fin' => ['nullable', 'date', 'after_or_equal:debut'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'intitule' => 'intitulé', 'periodicite' => 'périodicité', 'prochaine_echeance' => 'prochaine échéance',
            'echeance_libelle' => 'objet de l’échéance', 'responsable_id' => 'responsable',
        ];
    }
}
