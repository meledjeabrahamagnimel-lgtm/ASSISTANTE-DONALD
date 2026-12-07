<x-core::layouts.app :titre="'Transcription · '.$reunion->titre">
    <x-core::titre surtitre="Transcription complète" :titre="$reunion->titre" :sous="$reunion->debut_at->format('d/m/Y H\hi').' · '.$reunion->duree().' · '.$segments->total().' passage(s)'">
        <x-slot:actions>
            <a href="{{ route('reunions.show', $reunion) }}" class="btn btn-blanc btn-sm"><x-core::icone nom="retour" taille="15" /> Retour</a>
        </x-slot:actions>
    </x-core::titre>

    <div class="carte">
        @forelse($segments as $segment)
            <p class="ligne items-start text-sm">
                <span class="aide tabular-nums w-16 flex-none">{{ $segment->horodatage() }}</span>
                <span class="flex-1">{{ $segment->texte }}</span>
                @if($segment->source === 'serveur')<span class="badge b-contour flex-none">Serveur</span>@endif
            </p>
        @empty
            <x-core::vide icone="micro" texte="Aucune parole transcrite pour l’instant." />
        @endforelse
    </div>
    <div class="mt-4">{{ $segments->links() }}</div>
</x-core::layouts.app>
