<?php

namespace Modules\Finances\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Core\Casts\DateSimple;

/**
 * @property int $id
 * @property string $code
 * @property string $libelle
 * @property string $perimetre
 * @property string $type
 * @property int $solde_ouverture
 */
class Compte extends Model
{
    protected $table = 'comptes';

    protected $fillable = ['code', 'libelle', 'perimetre', 'type', 'solde_ouverture', 'date_ouverture'];

    protected function casts(): array
    {
        return ['solde_ouverture' => 'integer', 'date_ouverture' => DateSimple::class];
    }

    /**
     * @return HasMany<Mouvement, $this>
     */
    public function mouvements(): HasMany
    {
        return $this->hasMany(Mouvement::class);
    }

    /**
     * Les quatre trésoreries prévues par le cahier des charges (§10).
     *
     * @return list<array{code: string, libelle: string, perimetre: string, type: string}>
     */
    public static function parDefaut(): array
    {
        return [
            ['code' => 'caisse_cabinet', 'libelle' => 'Caisse cabinet', 'perimetre' => 'cabinet', 'type' => 'caisse'],
            ['code' => 'banque_boa', 'libelle' => 'Banque BOA', 'perimetre' => 'cabinet', 'type' => 'banque'],
            ['code' => 'caisse_perso', 'libelle' => 'Caisse perso', 'perimetre' => 'perso', 'type' => 'caisse'],
            ['code' => 'banque_perso', 'libelle' => 'Banque perso', 'perimetre' => 'perso', 'type' => 'banque'],
        ];
    }
}
