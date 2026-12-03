<?php

namespace Modules\Mobile\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Modules\Core\Models\AuditLog;
use Modules\Mobile\Http\Resources\TacheResource;
use Modules\Taches\Enums\StatutTache;
use Modules\Taches\Http\Requests\TacheRequest;
use Modules\Taches\Models\Tache;

/**
 * Tâches depuis le mobile : mêmes règles et même journal que le web.
 */
class TachesController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $filtre = $request->validate(['filtre' => ['nullable', Rule::in(['jour', 'ouvertes', 'faites'])]])['filtre'] ?? 'ouvertes';

        $requete = match ($filtre) {
            'jour' => Tache::query()->duJour(),
            'faites' => Tache::query()->where('statut', StatutTache::Faite)->latest('terminee_at'),
            default => Tache::query()->ouvertes(),
        };

        return TacheResource::collection($requete->parPriorite()->paginate(50)->withQueryString());
    }

    public function store(TacheRequest $request): JsonResponse
    {
        $tache = Tache::query()->create($request->validated() + ['source' => 'mobile']);
        AuditLog::noter('tache.creee', $tache, ['titre' => $tache->titre, 'canal' => 'mobile']);

        return (new TacheResource($tache->refresh()))->response()->setStatusCode(201);
    }

    public function show(Tache $tache): TacheResource
    {
        return new TacheResource($tache);
    }

    public function update(TacheRequest $request, Tache $tache): TacheResource
    {
        $tache->update($request->validated());
        AuditLog::noter('tache.modifiee', $tache, ['canal' => 'mobile']);

        return new TacheResource($tache);
    }

    public function basculer(Tache $tache): TacheResource
    {
        if ($tache->statut === StatutTache::Faite) {
            $tache->update(['statut' => StatutTache::AFaire, 'terminee_at' => null]);
        } else {
            $tache->marquerFaite();
        }
        AuditLog::noter('tache.basculee', $tache, ['statut' => $tache->statut->value, 'canal' => 'mobile']);

        return new TacheResource($tache);
    }

    public function reporter(Request $request, Tache $tache): TacheResource
    {
        $donnees = $request->validate(['echeance' => ['nullable', 'date']]);
        $nouvelle = isset($donnees['echeance']) ? Carbon::parse($donnees['echeance']) : ($tache->echeance_at ?? now())->copy()->addDay();

        $tache->reporter($nouvelle);
        AuditLog::noter('tache.reportee', $tache, ['echeance' => $nouvelle->toDateTimeString(), 'canal' => 'mobile']);

        return new TacheResource($tache);
    }

    public function destroy(Tache $tache): JsonResponse
    {
        $tache->delete();
        AuditLog::noter('tache.supprimee', $tache, ['canal' => 'mobile']);

        return response()->json(['message' => 'Tâche retirée.']);
    }
}
