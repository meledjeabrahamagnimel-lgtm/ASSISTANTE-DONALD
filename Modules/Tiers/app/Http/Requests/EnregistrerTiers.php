<?php

namespace Modules\Tiers\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Tiers\Enums\TypeTiers;
use Modules\Tiers\Models\Tiers;

class EnregistrerTiers extends FormRequest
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
            'type' => ['required', Rule::enum(TypeTiers::class)],
            'raison_sociale' => ['required', 'string', 'max:255'],
            'sigle' => ['nullable', 'string', 'max:60'],
            'forme_juridique' => ['nullable', 'string', 'max:30'],
            'rccm' => ['nullable', 'string', 'max:60'],
            'ncc' => ['nullable', 'string', 'max:30'],
            'regime_fiscal' => ['nullable', Rule::in(array_keys(Tiers::REGIMES))],
            'mois_cloture' => ['nullable', 'integer', 'between:1,12'],
            'secteur' => ['nullable', 'string', 'max:80'],
            'contact_nom' => ['nullable', 'string', 'max:255'],
            'contact_fonction' => ['nullable', 'string', 'max:80'],
            'telephone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9 +().-]+$/'],
            'whatsapp' => ['nullable', 'string', 'max:30', 'regex:/^[0-9 +().-]+$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'adresse' => ['nullable', 'string', 'max:255'],
            'ville' => ['nullable', 'string', 'max:80'],
            'pays' => ['nullable', 'string', 'max:60'],
            'site_web' => ['nullable', 'url', 'max:255'],
            'delai_paiement' => ['nullable', 'integer', 'min:0', 'max:365'],
            'actif' => ['sometimes', 'boolean'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['raison_sociale' => 'raison sociale', 'contact_nom' => 'nom du contact', 'delai_paiement' => 'délai de paiement', 'regime_fiscal' => 'régime fiscal', 'mois_cloture' => 'mois de clôture'];
    }
}
