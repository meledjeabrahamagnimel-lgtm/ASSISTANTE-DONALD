<?php

namespace Modules\Administration\Services;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;
use Modules\Administration\Models\ParametreConnexion;
use Modules\Core\Models\AuditLog;
use Throwable;

/**
 * Connexions réglables à chaud : les valeurs saisies dans l'administration sont
 * chiffrées en base et remplacent celles du .env au démarrage de chaque requête.
 *
 * Le cache ne contient que des valeurs chiffrées : aucun secret en clair hors mémoire.
 */
class Connexions
{
    private const CACHE = 'donalde.parametres_connexion';

    /** @var array<string, bool> Clés présentes dans .env avant application des surcharges. */
    private array $depuisEnv = [];

    /** @var array<string, bool> Clés surchargées par la base. */
    private array $depuisBase = [];

    /**
     * @return array<string, array{libelle: string, description: string, icone: string, champs: array<string, array{libelle: string, secret: bool}>}>
     */
    public function catalogue(): array
    {
        return config('administration.catalogue', []);
    }

    /**
     * @return list<string>
     */
    public function clesAutorisees(): array
    {
        return array_merge(...array_values(array_map(fn (array $s): array => array_keys($s['champs']), $this->catalogue())));
    }

    public function appliquer(): void
    {
        foreach ($this->clesAutorisees() as $cle) {
            $this->depuisEnv[$cle] = filled(config($cle));
        }

        try {
            $chiffrees = Cache::rememberForever(self::CACHE, fn (): array => Schema::hasTable('parametres_connexion')
                ? ParametreConnexion::query()->toBase()->pluck('valeur', 'cle')->all()
                : []);
        } catch (Throwable) {
            return;
        }

        $autorisees = array_flip($this->clesAutorisees());
        foreach ($chiffrees as $cle => $chiffree) {
            if (! isset($autorisees[$cle])) {
                continue;
            }

            try {
                config([$cle => Crypt::decryptString($chiffree)]);
                $this->depuisBase[$cle] = true;
            } catch (DecryptException) {
                report(new \RuntimeException("Paramètre de connexion illisible : {$cle} (APP_KEY changée ?)"));
            }
        }
    }

    /**
     * Origine d'une valeur : « base », « env » ou null si absente.
     */
    public function source(string $cle): ?string
    {
        return match (true) {
            $this->depuisBase[$cle] ?? false => 'base',
            $this->depuisEnv[$cle] ?? false => 'env',
            default => null,
        };
    }

    /**
     * Enregistre les champs d'un service. Champ secret vide = inchangé ;
     * les clés de $effacer sont supprimées (retour à la valeur du .env).
     *
     * @param  array<string, ?string>  $valeurs
     * @param  list<string>  $effacer
     */
    public function enregistrer(string $service, array $valeurs, array $effacer, ?int $auteur): void
    {
        $champs = $this->catalogue()[$service]['champs'] ?? [];
        $modifiees = [];

        foreach ($champs as $cle => $champ) {
            if (in_array($cle, $effacer, true)) {
                ParametreConnexion::query()->where('cle', $cle)->delete();
                $modifiees[] = $cle;

                continue;
            }

            $valeur = trim((string) ($valeurs[$cle] ?? ''));
            if ($valeur === '' || (! $champ['secret'] && $valeur === (string) config($cle))) {
                continue;
            }

            ParametreConnexion::query()->updateOrCreate(['cle' => $cle], ['valeur' => $valeur, 'modifie_par' => $auteur]);
            $modifiees[] = $cle;
        }

        Cache::forget(self::CACHE);

        if ($modifiees !== []) {
            AuditLog::noter('administration.connexion_modifiee', details: ['service' => $service, 'cles' => $modifiees]);
        }
    }
}
