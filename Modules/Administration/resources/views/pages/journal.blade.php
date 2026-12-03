<x-core::layouts.app titre="Journal d'audit">
    <x-core::titre surtitre="Super administration" titre="Journal d'audit" sous="Écriture seule, chaque entrée scellée par l'empreinte de la précédente : toute modification a posteriori est détectée.">
        <x-slot:actions>
            <form method="POST" action="{{ route('admin.journal.verifier') }}">@csrf<button class="btn btn-or"><x-core::icone nom="bouclier" /> Vérifier l'intégrité</button></form>
        </x-slot:actions>
    </x-core::titre>
    @include('administration::partials.onglets')

    <div class="flex flex-wrap gap-2 mb-4">
        @foreach($familles as $cle => $libelle)
            <a href="{{ route('admin.journal.index', $cle === '' ? [] : ['famille' => $cle]) }}" class="seg {{ $filtre === $cle ? 'actif-or' : '' }}">{{ $libelle }}</a>
        @endforeach
    </div>

    <section class="carte overflow-x-auto">
        <table class="tableau">
            <thead><tr><th>Date</th><th>Qui</th><th>Action</th><th>Adresse IP</th><th>Empreinte</th></tr></thead>
            <tbody>
            @forelse($entrees as $e)
                <tr>
                    <td class="whitespace-nowrap">{{ $e->created_at->format('d/m/Y H:i:s') }}</td>
                    <td><span class="badge {{ $e->acteur === 'donalde' ? 'b-or' : 'b-contour' }}">{{ $e->auteur() }}</span></td>
                    <td>{{ $e->libelle() }} <span class="aide block font-mono">{{ $e->action }}</span></td>
                    <td class="chiffre text-xs">{{ $e->ip ?? '—' }}</td>
                    <td class="chiffre text-xs muted">{{ $e->empreinte ? substr($e->empreinte, 0, 12).'…' : '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5"><x-core::vide icone="journal" texte="Aucune entrée." /></td></tr>
            @endforelse
            </tbody>
        </table>
    </section>
    <div class="mt-4">{{ $entrees->links() }}</div>
</x-core::layouts.app>
