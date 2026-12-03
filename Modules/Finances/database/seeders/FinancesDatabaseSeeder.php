<?php

namespace Modules\Finances\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Finances\Models\Compte;

class FinancesDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Compte::parDefaut() as $compte) {
            Compte::query()->firstOrCreate(['code' => $compte['code']], $compte + ['date_ouverture' => now()->startOfYear()]);
        }
    }
}
