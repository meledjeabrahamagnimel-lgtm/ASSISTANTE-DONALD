<?php

namespace Modules\Reunions\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Core\Enums\Pole;
use Modules\Reunions\Enums\StatutReunion;
use Modules\Reunions\Models\Reunion;

/**
 * @extends Factory<Reunion>
 */
class ReunionFactory extends Factory
{
    protected $model = Reunion::class;

    public function definition(): array
    {
        return [
            'titre' => 'Réunion '.fake()->words(3, true),
            'pole' => Pole::Cabinet,
            'participants' => 'Constant, Awa, Koffi',
            'statut' => StatutReunion::EnCours,
            'mode_transcription' => 'navigateur',
            'debut_at' => now()->subHour(),
        ];
    }

    public function terminee(): static
    {
        return $this->state(fn (): array => [
            'statut' => StatutReunion::Terminee,
            'fin_at' => now(),
            'rapport_at' => now(),
            'rapport' => [
                'contexte' => 'Point mensuel du cabinet.',
                'participants' => ['Constant', 'Awa'],
                'points' => ['Clôture des comptes de SOTRA'],
                'decisions' => ['Relancer SOTRA pour les pièces manquantes'],
                'actions' => [['qui' => 'Awa', 'quoi' => 'Relancer SOTRA', 'echeance' => now()->addDays(3)->toDateString()]],
                'suspens' => [],
                'prochaine_etape' => 'Point la semaine prochaine.',
            ],
        ]);
    }
}
