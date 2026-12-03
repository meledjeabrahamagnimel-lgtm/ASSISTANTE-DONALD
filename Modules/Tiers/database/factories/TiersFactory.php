<?php

namespace Modules\Tiers\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Tiers\Enums\TypeTiers;
use Modules\Tiers\Models\Tiers;

/**
 * @extends Factory<Tiers>
 */
class TiersFactory extends Factory
{
    protected $model = Tiers::class;

    public function definition(): array
    {
        return [
            'type' => TypeTiers::Client,
            'raison_sociale' => fake()->company(),
            'forme_juridique' => fake()->randomElement(['SARL', 'SA', 'SAS', 'EI']),
            'secteur' => fake()->randomElement(['BTP', 'Commerce', 'Services', 'Agro-industrie']),
            'contact_nom' => fake()->name(),
            'telephone' => '22507'.fake()->numerify('########'),
            'email' => fake()->companyEmail(),
            'ville' => fake()->randomElement(['Abidjan', 'Bouaké', 'Yamoussoukro', 'San-Pédro']),
            'delai_paiement' => 30,
        ];
    }

    public function fournisseur(): static
    {
        return $this->state(fn (): array => ['type' => TypeTiers::Fournisseur]);
    }
}
