<?php

namespace Modules\Messages\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Messages\Enums\StatutEnvoi;
use Modules\Messages\Models\Envoi;

/**
 * @extends Factory<Envoi>
 */
class EnvoiFactory extends Factory
{
    protected $model = Envoi::class;

    public function definition(): array
    {
        return [
            'canal' => 'mail',
            'destinataire_nom' => fake()->name(),
            'destinataire_adresse' => fake()->safeEmail(),
            'objet' => fake()->sentence(4),
            'corps' => fake()->paragraph(),
            'statut' => StatutEnvoi::AValider,
            'prepare_par' => 'donalde',
        ];
    }

    public function envoye(): static
    {
        return $this->state(fn (): array => ['statut' => StatutEnvoi::Envoye, 'valide_le' => now(), 'envoye_le' => now()]);
    }

    public function refuse(): static
    {
        return $this->state(fn (): array => ['statut' => StatutEnvoi::Refuse]);
    }
}
