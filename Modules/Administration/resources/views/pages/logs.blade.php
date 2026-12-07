<x-core::layouts.app titre="Journal technique">
    <x-core::titre surtitre="Surveillance" titre="Journal technique" sous="Derniers événements enregistrés par la plateforme. Clés, jetons et mots de passe sont masqués avant affichage." />

    <div class="flex flex-wrap gap-2 mb-4">
        @foreach($niveaux as $cle => $libelle)
            <a href="{{ route('admin.logs.index', ['niveau' => $cle]) }}" class="seg {{ $niveau === $cle ? 'actif' : '' }}">{{ $libelle }}</a>
        @endforeach
    </div>

    <section class="carte">
        @forelse($entrees as $entree)
            <details class="ligne !block text-sm">
                <summary class="flex items-start gap-3 cursor-pointer">
                    <span class="badge {{ in_array($entree['niveau'], ['error', 'critical', 'alert', 'emergency'], true) ? 'b-alerte' : ($entree['niveau'] === 'warning' ? 'b-attention' : 'b-contour') }} flex-none">{{ $entree['niveau'] }}</span>
                    <span class="flex-1 min-w-0"><span class="block font-semibold break-words">{{ $entree['message'] }}</span><span class="aide">{{ $entree['date'] }}</span></span>
                </summary>
                @if($entree['details'] !== '')
                    <pre class="mt-3 p-3 rounded-lg bg-black/5 text-xs overflow-x-auto whitespace-pre-wrap break-words">{{ $entree['details'] }}</pre>
                @endif
            </details>
        @empty
            <div class="p-5"><x-core::vide icone="journal" texte="Aucun événement pour ce filtre." /></div>
        @endforelse
    </section>
</x-core::layouts.app>
