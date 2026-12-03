<?php

namespace Modules\Taches\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Modules\Core\Enums\Pole;
use Modules\Core\Models\AuditLog;
use Modules\Taches\Enums\StatutTache;
use Modules\Taches\Http\Requests\TacheRequest;
use Modules\Taches\Models\Tache;

class TacheController extends Controller
{
    public function index(Request $request): View
    {
        $pole = Pole::tryFrom((string) $request->query('pole'));
        $vue = in_array($request->query('vue'), ['jour', 'ouvertes', 'faites', 'toutes'], true) ? $request->query('vue') : 'ouvertes';

        $taches = Tache::query()
            ->when($pole, fn ($q) => $q->where('pole', $pole))
            ->when($vue === 'jour', fn ($q) => $q->duJour())
            ->when($vue === 'ouvertes', fn ($q) => $q->ouvertes())
            ->when($vue === 'faites', fn ($q) => $q->where('statut', StatutTache::Faite))
            ->parPriorite()
            ->paginate(30)
            ->withQueryString();

        return view('taches::pages.index', compact('taches', 'pole', 'vue'));
    }

    public function store(TacheRequest $request): RedirectResponse
    {
        $tache = Tache::query()->create($request->validated());
        AuditLog::noter('tache.creee', $tache, ['titre' => $tache->titre]);

        return back()->with('succes', 'Tâche ajoutée.');
    }

    public function edit(Tache $tache): View
    {
        return view('taches::pages.edit', compact('tache'));
    }

    public function update(TacheRequest $request, Tache $tache): RedirectResponse
    {
        $tache->update($request->validated());
        AuditLog::noter('tache.modifiee', $tache);

        return redirect()->route('taches.index')->with('succes', 'Tâche mise à jour.');
    }

    public function basculer(Tache $tache): RedirectResponse
    {
        if ($tache->statut === StatutTache::Faite) {
            $tache->update(['statut' => StatutTache::AFaire, 'terminee_at' => null]);
        } else {
            $tache->marquerFaite();
        }
        AuditLog::noter('tache.basculee', $tache, ['statut' => $tache->statut->value]);

        return back();
    }

    public function reporter(Request $request, Tache $tache): RedirectResponse
    {
        $donnees = $request->validate(['echeance_at' => ['nullable', 'date']]);
        $nouvelle = isset($donnees['echeance_at'])
            ? Carbon::parse($donnees['echeance_at'])
            : ($tache->echeance_at ?? now())->copy()->addDay();

        $tache->reporter($nouvelle);
        AuditLog::noter('tache.reportee', $tache, ['echeance' => $nouvelle->toDateTimeString()]);

        return back()->with('succes', 'Reportée au '.$nouvelle->translatedFormat('l j F à H\hi').'.');
    }

    public function destroy(Tache $tache): RedirectResponse
    {
        $tache->delete();
        AuditLog::noter('tache.supprimee', $tache);

        return back()->with('succes', 'Tâche retirée.');
    }
}
