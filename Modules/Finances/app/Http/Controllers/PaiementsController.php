<?php

namespace Modules\Finances\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Core\Enums\Pole;
use Modules\Core\Models\AuditLog;
use Modules\Finances\Models\Compte;
use Modules\Finances\Models\PaiementRecurrent;

class PaiementsController extends Controller
{
    public function index(): View
    {
        return view('finances::pages.paiements', [
            'paiements' => PaiementRecurrent::query()->with('compte')->orderByDesc('actif')->orderBy('prochaine_echeance')->get(),
            'comptes' => Compte::query()->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $paiement = PaiementRecurrent::query()->create($request->validate([
            'libelle' => ['required', 'string', 'max:255'],
            'pole' => ['required', Rule::enum(Pole::class)],
            'montant' => ['required', 'integer', 'min:1'],
            'frequence' => ['required', 'in:mensuelle,trimestrielle,annuelle'],
            'prochaine_echeance' => ['required', 'date'],
            'rappel_jours_avant' => ['required', 'integer', 'between:0,30'],
            'compte_id' => ['nullable', 'exists:comptes,id'],
            'poste' => ['nullable', 'string', 'max:255'],
        ]));
        AuditLog::noter('paiement.cree', $paiement);

        return back()->with('succes', 'Paiement récurrent ajouté.');
    }

    public function payer(PaiementRecurrent $paiement): RedirectResponse
    {
        $paiement->marquerPaye();
        AuditLog::noter('paiement.paye', $paiement);

        return back()->with('succes', "« {$paiement->libelle} » payé. Prochaine échéance : {$paiement->prochaine_echeance->translatedFormat('j F Y')}.");
    }

    public function basculer(PaiementRecurrent $paiement): RedirectResponse
    {
        $paiement->update(['actif' => ! $paiement->actif]);

        return back();
    }
}
