<?php

namespace Modules\Contacts\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Contacts\Models\Contact;

/**
 * @extends Factory<Contact>
 */
class ContactFactory extends Factory
{
    protected $model = Contact::class;

    public function definition(): array
    {
        return [
            'nom' => fake()->name(),
            'relation' => fake()->randomElement(array_keys(Contact::RELATIONS)),
            'telephone' => '+225 07 '.fake()->numerify('## ## ## ##'),
            'whatsapp' => '22507'.fake()->numerify('########'),
            'email' => fake()->safeEmail(),
        ];
    }
}
