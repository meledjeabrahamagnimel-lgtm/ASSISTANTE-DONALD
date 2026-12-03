<?php

namespace Modules\Taches\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Core\Enums\Pole;
use Modules\Taches\Enums\Priorite;
use Modules\Taches\Enums\StatutTache;
use Modules\Taches\Models\Tache;

/**
 * @extends Factory<Tache>
 */
class TacheFactory extends Factory
{
    protected $model = Tache::class;

    public function definition(): array
    {
        return [
            'titre' => fake()->sentence(4),
            'pole' => fake()->randomElement(Pole::cases()),
            'priorite' => fake()->randomElement(Priorite::cases()),
            'statut' => StatutTache::AFaire,
            'echeance_at' => now()->setTime(fake()->numberBetween(8, 18), 0),
        ];
    }

    public function faite(): static
    {
        return $this->state(fn () => ['statut' => StatutTache::Faite, 'terminee_at' => now()]);
    }

    public function enRetard(): static
    {
        return $this->state(fn () => ['echeance_at' => now()->subDays(2)]);
    }
}
