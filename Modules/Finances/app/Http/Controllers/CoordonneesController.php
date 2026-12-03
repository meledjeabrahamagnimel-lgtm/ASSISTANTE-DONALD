<?php

namespace Modules\Finances\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Core\Models\AuditLog;
use Modules\Finances\Models\Compte;

/**
 * Coordonnées bancaires d'un compte : chiffrées en base, consultables et
 * modifiables uniquement après confirmation renforcée.
 */
class CoordonneesController extends Controller
{
    public function edit(Compte $compte): View
    {
        AuditLog::noter('finances.coordonnees_consultees', $compte);

        return view('finances::pages.coordonnees', compact('compte'));
    }

    public function update(Request $request, Compte $compte): RedirectResponse
    {
        $donnees = $request->validate([
            'etablissement' => ['nullable', 'string', 'max:120'],
            'titulaire' => ['nullable', 'string', 'max:120'],
            'numero_compte' => ['nullable', 'string', 'max:60', 'regex:/^[A-Za-z0-9 \-]+$/'],
        ]);

        $compte->update($donnees);
        AuditLog::noter('finances.coordonnees_modifiees', $compte);

        return redirect()->route('finances.index')->with('succes', 'Coordonnées enregistrées (chiffrées).');
    }
}
