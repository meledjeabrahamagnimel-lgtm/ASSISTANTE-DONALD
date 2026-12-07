<?php

namespace Modules\Travaux\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Travaux\Enums\StatutTravail;
use Modules\Travaux\Models\Travail;

/**
 * @extends Factory<Travail>
 */
class TravailFactory extends Factory
{
    protected $model = Travail::class;

    public function definition(): array
    {
        $consigne = 'Analyse '.fake()->words(4, true);

        return [
            'titre' => $consigne,
            'consigne' => $consigne,
            'format' => 'excel',
            'statut' => StatutTravail::EnAttente,
        ];
    }

    public function enCours(string $session = 'sesn_test'): static
    {
        return $this->state(fn (): array => [
            'statut' => StatutTravail::EnCours,
            'session_id' => $session,
            'debut_at' => now(),
        ]);
    }

    public function termine(): static
    {
        return $this->state(fn (): array => [
            'statut' => StatutTravail::Termine,
            'session_id' => 'sesn_test',
            'debut_at' => now()->subMinutes(12),
            'fin_at' => now(),
            'reponse' => 'Analyse terminée : voir le classeur joint.',
        ]);
    }
}
