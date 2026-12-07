<?php

namespace Modules\Reunions\Services;

use Modules\Reunions\Contracts\RedacteurRapport;
use Modules\Reunions\Models\Reunion;

/**
 * Compte rendu d'une réunion, même très longue : la transcription est
 * découpée en parties résumées une à une, puis une synthèse finale est
 * rédigée à partir de ces notes.
 */
class RapportReunion
{
    public function __construct(private RedacteurRapport $redacteur, private int $caracteresParPartie = 40000) {}

    /**
     * @return ?array<string, mixed> null si le moteur ne répond pas
     */
    public function rediger(Reunion $reunion): ?array
    {
        $transcription = $reunion->texteTranscription();

        if (trim($transcription) === '') {
            return [
                'contexte' => 'Aucune parole n’a été transcrite pendant cette réunion.',
                'participants' => [], 'points' => [], 'decisions' => [], 'actions' => [], 'suspens' => [], 'prochaine_etape' => null,
            ];
        }

        $infos = [
            'titre' => $reunion->titre,
            'date' => $reunion->debut_at->translatedFormat('l j F Y à H\hi'),
            'duree' => $reunion->duree(),
            'participants' => $reunion->participants,
            'pole' => $reunion->pole->libelle(),
        ];

        $parties = $this->decouper($transcription);

        if (count($parties) === 1) {
            return $this->redacteur->rediger($infos, $transcription, false);
        }

        $notes = [];
        foreach ($parties as $index => $partie) {
            $note = $this->redacteur->resumerPartie($reunion->titre, $partie, $index + 1, count($parties));
            if ($note === null) {
                return null;
            }
            $notes[] = 'Partie '.($index + 1).' sur '.count($parties).' :'."\n".$note;
        }

        return $this->redacteur->rediger($infos, implode("\n\n", $notes), true);
    }

    /**
     * Découpe la transcription en parties d'environ N caractères, sans couper une ligne.
     *
     * @return list<string>
     */
    public function decouper(string $transcription): array
    {
        $parties = [];
        $courante = '';

        foreach (explode("\n", $transcription) as $ligne) {
            if ($courante !== '' && mb_strlen($courante) + mb_strlen($ligne) + 1 > $this->caracteresParPartie) {
                $parties[] = $courante;
                $courante = '';
            }
            $courante .= ($courante === '' ? '' : "\n").$ligne;
        }

        if ($courante !== '') {
            $parties[] = $courante;
        }

        return $parties;
    }
}
