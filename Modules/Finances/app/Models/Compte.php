<?php

namespace Modules\Finances\Models;

use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Core\Casts\DateSimple;
use Modules\Core\Support\Masque;

/**
 * @property int $id
 * @property string $code
 * @property string $libelle
 * @property string $perimetre
 * @property string $type
 * @property int $solde_ouverture
 * @property ?string $etablissement
 * @property ?string $titulaire
 * @property ?string $numero_compte
 */
#[Hidden(['titulaire', 'numero_compte'])]
class Compte extends Model
{
    protected $table = 'comptes';

    protected $fillable = ['code', 'libelle', 'perimetre', 'type', 'solde_ouverture', 'date_ouverture', 'etablissement', 'titulaire', 'numero_compte'];

    protected function casts(): array
    {
        return [
            'solde_ouverture' => 'integer',
            'date_ouverture' => DateSimple::class,
            'titulaire' => 'encrypted',
            'numero_compte' => 'encrypted',
        ];
    }

    /**
     * Numéro affiché masqué : le numéro complet ne quitte jamais le serveur,
     * n'est jamais transmis à l'IA et n'apparaît que dans le formulaire protégé.
     */
    public function numeroMasque(): ?string
    {
        return Masque::numero($this->numero_compte);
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
