<?php

namespace Modules\Administration\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Administration\Services\JournalTechnique;

/**
 * Derniers événements techniques (erreurs, alertes) de la plateforme.
 */
class JournalTechniqueController extends Controller
{
    public function __invoke(Request $request, JournalTechnique $journal): View
    {
        $niveau = array_key_exists((string) $request->query('niveau'), JournalTechnique::NIVEAUX) ? (string) $request->query('niveau') : 'error';

        return view('administration::pages.logs', [
            'niveau' => $niveau,
            'niveaux' => JournalTechnique::NIVEAUX,
            'entrees' => $journal->derniers($niveau),
        ]);
    }
}
