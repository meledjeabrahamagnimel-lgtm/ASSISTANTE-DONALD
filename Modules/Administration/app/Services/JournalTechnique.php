<?php

namespace Modules\Administration\Services;

/**
 * Lecture des derniers événements du journal technique de Laravel
 * (storage/logs), avec masquage des secrets avant affichage.
 */
class JournalTechnique
{
    /** Octets lus à la fin de chaque fichier. */
    private const LECTURE_MAX = 524288;

    /** @var array<string, string> */
    public const NIVEAUX = ['' => 'Tout', 'error' => 'Erreurs', 'warning' => 'Alertes', 'info' => 'Informations'];

    public function __construct(private ?string $dossier = null) {}

    /**
     * @return list<array{date: string, niveau: string, message: string, details: string}>
     */
    public function derniers(string $niveau = '', int $nombre = 100): array
    {
        $entrees = [];
        foreach ($this->fichiers() as $fichier) {
            $entrees = [...$this->lire($fichier), ...$entrees];
            if (count($entrees) >= $nombre * 3) {
                break;
            }
        }

        $entrees = array_values(array_filter($entrees, fn (array $e): bool => match ($niveau) {
            'error' => in_array($e['niveau'], ['error', 'critical', 'alert', 'emergency'], true),
            'warning' => $e['niveau'] === 'warning',
            'info' => in_array($e['niveau'], ['info', 'notice', 'debug'], true),
            default => true,
        }));

        return array_slice(array_reverse($entrees), 0, $nombre);
    }

    /**
     * Masque clés d'API, jetons et mots de passe éventuellement présents dans un message.
     */
    public static function masquer(string $texte): string
    {
        return (string) preg_replace(
            [
                '/sk-ant-[A-Za-z0-9_\-]+/',
                '/\b(Bearer|Basic)\s+[A-Za-z0-9._\-+\/=]+/i',
                '/(["\']?(?:password|mot_de_passe|passwd|secret|token|jeton|api[_-]?key|cle_api|xi-api-key|authorization)["\']?\s*[:=]>?\s*)(["\']?)[^"\'\s,}\]]+/i',
                '/\bdnd_[A-Za-z0-9]{20,}/',
            ],
            ['sk-ant-•••', '$1 •••', '$1$2•••', 'dnd_•••'],
            $texte,
        );
    }

    /**
     * @return list<string>
     */
    private function fichiers(): array
    {
        $fichiers = glob(($this->dossier ?? storage_path('logs')).'/*.log') ?: [];
        usort($fichiers, fn (string $a, string $b): int => filemtime($b) <=> filemtime($a));

        return $fichiers;
    }

    /**
     * @return list<array{date: string, niveau: string, message: string, details: string}>
     */
    private function lire(string $fichier): array
    {
        $taille = (int) filesize($fichier);
        $flux = fopen($fichier, 'rb');
        if ($flux === false) {
            return [];
        }
        fseek($flux, max(0, $taille - self::LECTURE_MAX));
        $contenu = (string) stream_get_contents($flux);
        fclose($flux);

        $entrees = [];
        foreach (preg_split('/\R(?=\[\d{4}-\d{2}-\d{2}[ T])/', $contenu) ?: [] as $bloc) {
            if (! preg_match('/^\[(\d{4}-\d{2}-\d{2}[ T][\d:.+\-]+)\]\s+[\w-]+\.(\w+):\s?(.*)/s', $bloc, $m)) {
                continue;
            }
            $lignes = preg_split('/\R/', $m[3]) ?: [];
            $entrees[] = [
                'date' => $m[1],
                'niveau' => strtolower($m[2]),
                'message' => self::masquer(mb_substr((string) array_shift($lignes), 0, 600)),
                'details' => self::masquer(implode("\n", array_slice($lignes, 0, 15))),
            ];
        }

        return $entrees;
    }
}
