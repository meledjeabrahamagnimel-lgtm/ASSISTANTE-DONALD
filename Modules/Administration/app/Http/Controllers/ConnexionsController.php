<?php

namespace Modules\Administration\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Administration\Services\Connexions;

/**
 * Gestion des connexions (clés API, jetons, adresses) : chiffrées en base,
 * jamais réaffichées, chaque modification journalisée.
 */
class ConnexionsController extends Controller
{
    public function index(Connexions $connexions): View
    {
        $services = collect($connexions->catalogue())->map(fn (array $service): array => [
            ...$service,
            'champs' => collect($service['champs'])->map(fn (array $champ, string $cle): array => [
                ...$champ,
                'nom' => str_replace('.', '__', $cle),
                'source' => $connexions->source($cle),
                'valeur' => $champ['secret'] ? null : config($cle),
            ])->all(),
        ]);

        return view('administration::pages.connexions', compact('services'));
    }

    public function update(Request $request, Connexions $connexions, string $service): RedirectResponse
    {
        $champs = $connexions->catalogue()[$service]['champs'] ?? abort(404);

        $regles = ['effacer' => ['array'], 'effacer.*' => ['string']];
        foreach ($champs as $cle => $champ) {
            $nom = str_replace('.', '__', $cle);
            $regles[$nom] = str_ends_with($cle, '.url')
                ? ['nullable', 'url:https', 'max:255']
                : ['nullable', 'string', 'max:8000'];
        }

        $donnees = $request->validate($regles);
        $valeurs = [];
        foreach (array_keys($champs) as $cle) {
            $valeurs[$cle] = $donnees[str_replace('.', '__', $cle)] ?? null;
        }
        $effacer = array_values(array_intersect(array_map(fn (string $n): string => str_replace('__', '.', $n), $donnees['effacer'] ?? []), array_keys($champs)));

        $connexions->enregistrer($service, $valeurs, $effacer, $request->user()->id);

        return redirect()->route('admin.connexions.index')->with('succes', 'Connexion « '.$connexions->catalogue()[$service]['libelle'].' » enregistrée.');
    }
}
