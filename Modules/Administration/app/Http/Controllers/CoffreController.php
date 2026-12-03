<?php

namespace Modules\Administration\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Administration\Models\CleCoffre;
use Modules\Administration\Services\Coffre;

/**
 * Coffre de clés libres : ajout, remplacement et suppression de clés nommées.
 * Les valeurs ne sont jamais renvoyées au navigateur.
 */
class CoffreController extends Controller
{
    public function index(): View
    {
        $cles = CleCoffre::query()->with('auteur:id,name')->orderBy('nom')->get(['id', 'nom', 'description', 'apercu', 'modifie_par', 'updated_at']);

        return view('administration::pages.coffre', compact('cles'));
    }

    public function store(Request $request, Coffre $coffre): RedirectResponse
    {
        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:80', 'regex:/^[a-z][a-z0-9_]*$/'],
            'description' => ['nullable', 'string', 'max:255'],
            'valeur' => ['required', 'string', 'max:8000'],
        ], ['nom.regex' => 'Nom en minuscules, chiffres et _ (ex. sendgrid_cle_api).']);

        $existe = $coffre->existe($donnees['nom']);
        if (! $existe && CleCoffre::query()->count() >= (int) config('administration.coffre.limite', 100)) {
            return back()->withErrors(['nom' => 'Le coffre est plein : supprimez une clé inutilisée.']);
        }

        $coffre->ranger($donnees['nom'], trim($donnees['valeur']), $donnees['description'] ?? null, $request->user()->id);

        return redirect()->route('admin.coffre.index')->with('succes', $existe ? "Clé « {$donnees['nom']} » remplacée." : "Clé « {$donnees['nom']} » ajoutée au coffre.");
    }

    public function destroy(CleCoffre $cle, Coffre $coffre): RedirectResponse
    {
        $coffre->retirer($cle);

        return redirect()->route('admin.coffre.index')->with('succes', "Clé « {$cle->nom} » supprimée.");
    }
}
