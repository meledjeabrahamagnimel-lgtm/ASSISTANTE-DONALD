<?php

namespace Modules\Core\Console;

use App\Models\User;
use Illuminate\Console\Command;
use Modules\Core\Enums\Role;
use Modules\Core\Models\AuditLog;

/**
 * Crée les accès initiaux (super administrateur et administrateur) à partir
 * d'un fichier hors dépôt (scripts/acces.env). Un compte existant garde son
 * mot de passe, sauf avec --reinitialiser.
 */
class CreerAcces extends Command
{
    protected $signature = 'donalde:acces
        {fichier=scripts/acces.env : Fichier des accès (format CLE=valeur)}
        {--reinitialiser : Remplace aussi le mot de passe des comptes existants}';

    protected $description = 'Crée les accès super administrateur et administrateur de Donalde';

    public function handle(): int
    {
        $chemin = base_path((string) $this->argument('fichier'));

        if (! is_file($chemin)) {
            $this->error("Fichier introuvable : {$this->argument('fichier')} (copier scripts/acces.env.example).");

            return self::FAILURE;
        }

        $valeurs = $this->lire($chemin);
        $comptes = [
            ['SUPERADMIN', Role::SuperAdmin, 'Super administrateur'],
            ['ADMIN', Role::Proprietaire, 'KEYMAN Constant'],
        ];

        foreach ($comptes as [$prefixe, $role, $nomParDefaut]) {
            $email = $valeurs["{$prefixe}_EMAIL"] ?? '';
            $motDePasse = $valeurs["{$prefixe}_MOT_DE_PASSE"] ?? '';

            if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($motDePasse) < 10) {
                $this->error("{$prefixe} : adresse invalide ou mot de passe de moins de 10 caractères.");

                return self::FAILURE;
            }

            $utilisateur = User::query()->firstOrNew(['email' => $email]);
            $nouveau = ! $utilisateur->exists;
            $utilisateur->name = $valeurs["{$prefixe}_NOM"] ?? $utilisateur->name ?? $nomParDefaut;

            if ($nouveau || $this->option('reinitialiser')) {
                $utilisateur->password = $motDePasse;
            }

            $utilisateur->forceFill(['role' => $role, 'actif' => true, 'email_verified_at' => $utilisateur->email_verified_at ?? now()])->save();
            AuditLog::noter($nouveau ? 'acces.cree' : 'acces.mis_a_jour', $utilisateur, ['role' => $role->value], 'systeme');

            $this->info(sprintf('%s %s : %s', $nouveau ? 'Créé' : 'Mis à jour', $role->libelle(), $email));
        }

        $this->warn('Supprimez scripts/acces.env du serveur, puis changez les mots de passe et activez la double authentification (menu Sécurité).');

        return self::SUCCESS;
    }

    /**
     * @return array<string, string>
     */
    private function lire(string $chemin): array
    {
        $valeurs = [];
        foreach (file($chemin, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $ligne) {
            if (str_starts_with(trim($ligne), '#') || ! str_contains($ligne, '=')) {
                continue;
            }
            [$cle, $valeur] = explode('=', $ligne, 2);
            $cle = trim(str_replace("\u{FEFF}", '', $cle));
            $valeurs[$cle] = trim(trim($valeur), "\"'");
        }

        return $valeurs;
    }
}
