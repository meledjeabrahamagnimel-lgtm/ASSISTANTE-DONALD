<?php

namespace Modules\Finances\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Core\Models\AuditLog;
use Modules\Finances\Models\LigneBudget;
use Modules\Finances\Services\Tresorerie;

class BudgetController extends Controller
{
    public function index(Request $request, Tresorerie $tresorerie): View
    {
        $perimetre = $request->query('perimetre') === 'perso' ? 'perso' : 'cabinet';
        $annee = (int) $request->query('annee', now()->year);
        $mois = (int) $request->query('mois', now()->month);

        return view('finances::pages.budget', [
            'perimetre' => $perimetre,
            'annee' => $annee,
            'mois' => $mois,
            'lignes' => $tresorerie->executionBudget($perimetre, $annee, $mois),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'perimetre' => ['required', 'in:cabinet,perso'],
            'annee' => ['required', 'integer', 'between:2020,2100'],
            'mois' => ['required', 'integer', 'between:1,12'],
            'sens' => ['required', 'in:encaissement,decaissement'],
            'poste' => ['required', 'string', 'max:255'],
            'montant_prevu' => ['required', 'integer', 'min:0'],
        ]);

        $ligne = LigneBudget::query()->updateOrCreate(
            collect($donnees)->except('montant_prevu')->all(),
            ['montant_prevu' => $donnees['montant_prevu']],
        );
        AuditLog::noter('budget.ligne', $ligne);

        return back()->with('succes', 'Prévision enregistrée.');
    }
}
