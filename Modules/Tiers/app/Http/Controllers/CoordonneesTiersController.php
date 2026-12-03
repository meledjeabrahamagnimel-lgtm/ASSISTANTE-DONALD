<?php

namespace Modules\Tiers\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Core\Models\AuditLog;
use Modules\Tiers\Models\Tiers;

/**
 * Coordonnées bancaires d'un tiers : chiffrées, accessibles après confirmation renforcée.
 */
class CoordonneesTiersController extends Controller
{
    public function edit(Tiers $tiers): View
    {
        AuditLog::noter('tiers.coordonnees_consultees', $tiers);

        return view('tiers::pages.coordonnees', compact('tiers'));
    }

    public function update(Request $request, Tiers $tiers): RedirectResponse
    {
        $donnees = $request->validate(['coordonnees_bancaires' => ['nullable', 'string', 'max:120', 'regex:/^[A-Za-z0-9 \-]+$/']]);

        $tiers->update($donnees);
        AuditLog::noter('tiers.coordonnees_modifiees', $tiers);

        return redirect()->route('tiers.show', $tiers)->with('succes', 'Coordonnées enregistrées (chiffrées).');
    }
}
