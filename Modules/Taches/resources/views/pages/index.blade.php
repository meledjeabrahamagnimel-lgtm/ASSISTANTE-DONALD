<x-core::layouts.app titre="Tâches">
    <div x-data="{ ajout: {{ $errors->any() ? 'true' : 'false' }} }">
        <x-core::titre surtitre="Tâches" titre="Tous vos engagements" sous="Cabinet, famille, Église, études, vie sociale : une seule liste, triée par priorité.">
            <x-slot:actions>
                <button type="button" class="btn btn-or" @click="ajout = !ajout"><x-core::icone nom="plus" /> Nouvelle tâche</button>
            </x-slot:actions>
        </x-core::titre>

        <form x-cloak x-show="ajout" x-transition method="POST" action="{{ route('taches.store') }}" class="carte p-6 mb-6">
            @csrf
            @include('taches::partials.formulaire')
            <div class="flex justify-end gap-2 mt-4">
                <button type="button" class="btn btn-blanc" @click="ajout = false">Annuler</button>
                <button class="btn btn-noir"><x-core::icone nom="check" /> Ajouter</button>
            </div>
        </form>

        <div class="flex flex-wrap gap-2 mb-3">
            @foreach(['jour' => "Aujourd'hui", 'ouvertes' => 'Ouvertes', 'faites' => 'Faites', 'toutes' => 'Toutes'] as $cle => $libelle)
                <a href="{{ request()->fullUrlWithQuery(['vue' => $cle, 'page' => null]) }}" class="seg {{ $vue === $cle ? 'actif' : '' }}">{{ $libelle }}</a>
            @endforeach
        </div>
        <div class="flex gap-2 mb-6 overflow-x-auto pb-1 -mx-4 px-4 md:mx-0 md:px-0">
            <a href="{{ request()->fullUrlWithQuery(['pole' => null, 'page' => null]) }}" class="seg {{ $pole ? '' : 'actif-or' }}">Tous les pôles</a>
            @foreach(\Modules\Core\Enums\Pole::cases() as $p)
                <a href="{{ request()->fullUrlWithQuery(['pole' => $p->value, 'page' => null]) }}" class="seg {{ $pole === $p ? 'actif-or' : '' }}">{{ $p->court() }}</a>
            @endforeach
        </div>

        <div class="carte">
            @forelse($taches as $tache)
                @include('taches::partials.ligne')
            @empty
                <x-core::vide icone="tache" texte="Aucune tâche ici. Dictez-en une à Donalde ou ajoutez-la." />
            @endforelse
        </div>
        <div class="mt-4">{{ $taches->links() }}</div>
    </div>
</x-core::layouts.app>
