<?php

namespace Modules\Tiers\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Tiers\Enums\Periodicite;
use Modules\Tiers\Enums\StatutMission;
use Modules\Tiers\Enums\TypeMission;
use Modules\Tiers\Models\Mission;
use Modules\Tiers\Models\Tiers;

/**
 * @extends Factory<Mission>
 */
class MissionFactory extends Factory
{
    protected $model = Mission::class;

    public function definition(): array
    {
        return [
            'tiers_id' => Tiers::factory(),
            'type' => TypeMission::Comptabilite,
            'statut' => StatutMission::EnCours,
            'exercice' => (int) now()->year,
            'periodicite' => Periodicite::Mensuelle,
            'honoraires' => fake()->randomElement([150000, 250000, 500000]),
            'prochaine_echeance' => now()->addDays(10)->toDateString(),
            'echeance_libelle' => 'Saisie et rapprochements',
        ];
    }

    public function fiscalite(): static
    {
        return $this->state(['type' => TypeMission::Fiscalite, 'echeance_libelle' => 'Déclaration TVA']);
    }

    public function audit(): static
    {
        return $this->state(['type' => TypeMission::Audit, 'periodicite' => Periodicite::Ponctuelle, 'echeance_libelle' => 'Remise du rapport']);
    }
}
