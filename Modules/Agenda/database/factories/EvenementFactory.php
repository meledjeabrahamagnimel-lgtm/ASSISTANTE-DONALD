<?php

namespace Modules\Agenda\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Agenda\Models\Evenement;
use Modules\Core\Enums\Pole;

/**
 * @extends Factory<Evenement>
 */
class EvenementFactory extends Factory
{
    protected $model = Evenement::class;

    public function definition(): array
    {
        $debut = now()->setTime(fake()->numberBetween(8, 17), 0);

        return [
            'titre' => fake()->sentence(3),
            'pole' => fake()->randomElement(Pole::cases()),
            'debut_at' => $debut,
            'fin_at' => $debut->copy()->addHour(),
        ];
    }

    public function protege(): static
    {
        return $this->state(fn () => ['creneau_protege' => true]);
    }
}
