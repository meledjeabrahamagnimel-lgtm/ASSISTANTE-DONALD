<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\Finances\Database\Seeders\FinancesDatabaseSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Prépare une installation neuve : les 4 comptes de trésorerie et,
     * si le .env le renseigne, le compte du propriétaire.
     */
    public function run(): void
    {
        $this->call(FinancesDatabaseSeeder::class);

        $email = config('core.proprietaire.email');
        $motDePasse = config('core.proprietaire.mot_de_passe');

        if (filled($email) && filled($motDePasse)) {
            User::query()->updateOrCreate(['email' => $email], [
                'name' => config('assistant.proprietaire'),
                'password' => Hash::make($motDePasse),
            ]);
        } else {
            $this->command?->warn('Aucun propriétaire créé : lancez php artisan donalde:proprietaire <email>.');
        }
    }
}
