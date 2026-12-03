<x-core::layouts.app :titre="$mission->titre()">
    <x-core::titre :surtitre="$mission->tiers->nomAffiche()" :titre="'Mission · '.$mission->titre()" />
    <form method="POST" action="{{ route('tiers.missions.update', $mission) }}" class="flex flex-col gap-6">
        @csrf @method('PUT')
        <section class="carte p-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @include('tiers::partials.mission-champs')
        </section>
        <div class="flex justify-between gap-3">
            <a href="{{ route('tiers.show', $mission->tiers) }}" class="btn btn-texte"><x-core::icone nom="retour" /> Annuler</a>
            <button class="btn btn-noir"><x-core::icone nom="check" /> Enregistrer</button>
        </div>
    </form>
    <form method="POST" action="{{ route('tiers.missions.destroy', $mission) }}" class="mt-6" data-confirmer="Supprimer définitivement cette mission ?">
        @csrf @method('DELETE')
        <button class="btn btn-texte btn-sm text-alerte"><x-core::icone nom="poubelle" /> Supprimer la mission</button>
    </form>
</x-core::layouts.app>
