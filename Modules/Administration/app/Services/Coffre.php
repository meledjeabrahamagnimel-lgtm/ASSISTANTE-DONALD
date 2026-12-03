<?php

namespace Modules\Administration\Services;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Modules\Administration\Models\CleCoffre;
use Modules\Core\Models\AuditLog;

/**
 * Coffre de clés libres : toute clé non prévue au catalogue (nouveau service,
 * API partenaire…) s'ajoute depuis l'administration, sans toucher au code.
 *
 * Lecture : app(Coffre::class)->lire('nom_de_la_cle'). Le cache ne garde que
 * des valeurs chiffrées ; une clé du coffre ne surcharge jamais la configuration.
 */
class Coffre
{
    private const CACHE = 'donalde.coffre_cles';

    public function lire(string $nom): ?string
    {
        $chiffree = $this->chiffrees()[$nom] ?? null;
        if ($chiffree === null) {
            return null;
        }

        try {
            return Crypt::decryptString($chiffree);
        } catch (DecryptException) {
            report(new \RuntimeException("Clé du coffre illisible : {$nom} (APP_KEY changée ?)"));

            return null;
        }
    }

    public function existe(string $nom): bool
    {
        return array_key_exists($nom, $this->chiffrees());
    }

    public function ranger(string $nom, string $valeur, ?string $description, ?int $auteur): CleCoffre
    {
        $cle = CleCoffre::query()->firstOrNew(['nom' => $nom]);
        $nouvelle = ! $cle->exists;

        $cle->fill([
            'valeur' => $valeur,
            'apercu' => mb_strlen($valeur) >= 12 ? mb_substr($valeur, -4) : null,
            'description' => $description ?? $cle->description,
            'modifie_par' => $auteur,
        ])->save();

        $this->oublier();
        AuditLog::noter($nouvelle ? 'administration.coffre_cle_ajoutee' : 'administration.coffre_cle_remplacee', details: ['nom' => $nom]);

        return $cle;
    }

    public function retirer(CleCoffre $cle): void
    {
        $nom = $cle->nom;
        $cle->delete();

        $this->oublier();
        AuditLog::noter('administration.coffre_cle_supprimee', details: ['nom' => $nom]);
    }

    /**
     * @return array<string, string> nom => valeur chiffrée
     */
    private function chiffrees(): array
    {
        return Cache::rememberForever(self::CACHE, fn (): array => CleCoffre::query()->toBase()->pluck('valeur', 'nom')->all());
    }

    private function oublier(): void
    {
        Cache::forget(self::CACHE);
    }
}
