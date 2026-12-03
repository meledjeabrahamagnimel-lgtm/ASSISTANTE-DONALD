<?php

namespace Modules\Agenda\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Agenda\Models\Evenement;
use Modules\Core\Enums\Pole;
use Modules\Core\Models\AuditLog;

class AgendaController extends Controller
{
    public function index(Request $request): View
    {
        $pole = Pole::tryFrom((string) $request->query('pole'));
        $debut = Carbon::parse($request->query('semaine', now()->toDateString()))->startOfWeek();
        $fin = $debut->copy()->endOfWeek();

        $evenements = Evenement::query()->entre($debut, $fin)
            ->when($pole, fn ($q) => $q->where('pole', $pole))
            ->get()
            ->groupBy(fn (Evenement $e) => $e->debut_at->toDateString());

        return view('agenda::pages.index', compact('evenements', 'pole', 'debut', 'fin'));
    }

    public function store(Request $request): RedirectResponse
    {
        $evenement = Evenement::query()->create($this->valider($request));
        AuditLog::noter('evenement.cree', $evenement, ['titre' => $evenement->titre]);

        $conflits = Evenement::conflitsProteges($evenement->debut_at, $evenement->finEffective(), $evenement->id);

        return back()->with(
            $conflits->isEmpty() ? 'succes' : 'alerte',
            $conflits->isEmpty() ? 'Événement ajouté.' : 'Ajouté, mais il empiète sur un créneau protégé : '.$conflits->pluck('titre')->join(', ').'.'
        );
    }

    public function update(Request $request, Evenement $evenement): RedirectResponse
    {
        $evenement->update($this->valider($request));
        AuditLog::noter('evenement.modifie', $evenement);

        return back()->with('succes', 'Événement mis à jour.');
    }

    public function destroy(Evenement $evenement): RedirectResponse
    {
        $evenement->delete();
        AuditLog::noter('evenement.supprime', $evenement);

        return back()->with('succes', 'Événement retiré.');
    }

    /**
     * @return array<string, mixed>
     */
    private function valider(Request $request): array
    {
        $donnees = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'pole' => ['required', Rule::enum(Pole::class)],
            'debut_at' => ['required', 'date'],
            'fin_at' => ['nullable', 'date', 'after_or_equal:debut_at'],
            'lieu' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'creneau_protege' => ['sometimes', 'boolean'],
        ], [], ['debut_at' => 'début', 'fin_at' => 'fin', 'pole' => 'pôle']);

        $donnees['creneau_protege'] = $request->boolean('creneau_protege');

        return $donnees;
    }
}
