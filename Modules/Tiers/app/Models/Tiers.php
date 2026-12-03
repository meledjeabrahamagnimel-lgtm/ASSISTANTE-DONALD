<?php

namespace Modules\Tiers\Models;

use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Modules\Core\Support\Masque;
use Modules\Tiers\Database\Factories\TiersFactory;
use Modules\Tiers\Enums\TypeTiers;

/**
 * Client, fournisseur, prospect ou partenaire du cabinet.
 *
 * @property int $id
 * @property TypeTiers $type
 * @property string $raison_sociale
 * @property ?string $coordonnees_bancaires
 */
#[Hidden(['coordonnees_bancaires'])]
class Tiers extends Model
{
    /** @use HasFactory<TiersFactory> */
    use HasFactory;

    protected $table = 'tiers';

    /**
     * Interactions : nature => libellé.
     *
     * @var array<string, string>
     */
    public const NATURES = [
        'appel' => 'Appel', 'reunion' => 'Réunion', 'mail' => 'E-mail', 'whatsapp' => 'WhatsApp',
        'devis' => 'Devis', 'facture' => 'Facture', 'paiement' => 'Paiement', 'autre' => 'Autre',
    ];

    /**
     * Régimes d'imposition (Côte d'Ivoire) : code => libellé.
     *
     * @var array<string, string>
     */
    public const REGIMES = [
        'rni' => 'Réel normal (RNI)', 'rsi' => 'Réel simplifié (RSI)', 'rme' => 'Microentreprises (RME)',
        'entreprenant' => 'Entreprenant', 'exonere' => 'Exonéré / non soumis',
    ];

    protected $fillable = [
        'type', 'raison_sociale', 'sigle', 'forme_juridique', 'rccm', 'ncc', 'regime_fiscal', 'mois_cloture', 'secteur',
        'contact_nom', 'contact_fonction', 'telephone', 'whatsapp', 'email', 'adresse', 'ville', 'pays',
        'site_web', 'delai_paiement', 'coordonnees_bancaires', 'actif', 'notes',
    ];

    protected $attributes = ['actif' => true, 'pays' => 'Côte d’Ivoire'];

    protected function casts(): array
    {
        return [
            'type' => TypeTiers::class,
            'actif' => 'boolean',
            'delai_paiement' => 'integer',
            'mois_cloture' => 'integer',
            'coordonnees_bancaires' => 'encrypted',
        ];
    }

    protected static function newFactory(): TiersFactory
    {
        return TiersFactory::new();
    }

    /**
     * @return HasMany<Interaction, $this>
     */
    public function interactions(): HasMany
    {
        return $this->hasMany(Interaction::class)->latest('date')->latest('id');
    }

    /**
     * @return HasMany<Mission, $this>
     */
    public function missions(): HasMany
    {
        return $this->hasMany(Mission::class);
    }

    /**
     * @param  Builder<self>  $requete
     */
    public function scopeRecherche(Builder $requete, ?string $texte): void
    {
        if (blank($texte)) {
            return;
        }

        $motif = '%'.str_replace(['%', '_'], ['\%', '\_'], $texte).'%';
        $requete->where(fn (Builder $q) => $q->where('raison_sociale', 'like', $motif)
            ->orWhere('sigle', 'like', $motif)
            ->orWhere('contact_nom', 'like', $motif)
            ->orWhere('ville', 'like', $motif)
            ->orWhere('secteur', 'like', $motif));
    }

    public function regimeFiscal(): ?string
    {
        return self::REGIMES[$this->regime_fiscal] ?? null;
    }

    public function clotureExercice(): ?string
    {
        return $this->mois_cloture ? Carbon::create(2000, $this->mois_cloture, 1)->endOfMonth()->translatedFormat('j F') : null;
    }

    public function nomAffiche(): string
    {
        return $this->sigle ? "{$this->raison_sociale} ({$this->sigle})" : $this->raison_sociale;
    }

    public function initiales(): string
    {
        return mb_strtoupper(mb_substr($this->sigle ?: $this->raison_sociale, 0, 2));
    }

    public function coordonneesMasquees(): ?string
    {
        return Masque::numero($this->coordonnees_bancaires);
    }

    public function lienWhatsApp(string $message = ''): ?string
    {
        $numero = preg_replace('/\D/', '', (string) ($this->whatsapp ?: $this->telephone));

        return $numero ? 'https://wa.me/'.$numero.($message !== '' ? '?text='.rawurlencode($message) : '') : null;
    }
}
