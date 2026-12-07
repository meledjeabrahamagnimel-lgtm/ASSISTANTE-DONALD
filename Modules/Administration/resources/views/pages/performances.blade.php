<x-core::layouts.app titre="Temps de réponse">
    <x-core::titre surtitre="Surveillance" titre="Temps de réponse" sous="Durée des pages, des réponses du moteur IA, de la voix et de la relève des courriels. Mesures conservées 14 jours." />

    <div class="flex flex-wrap gap-2 mb-6">
        @foreach($periodes as $cle => $libelle)
            <a href="{{ route('admin.performances.index', ['periode' => $cle]) }}" class="seg {{ $periode === $cle ? 'actif' : '' }}">{{ $libelle }}</a>
        @endforeach
    </div>

    <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        @foreach($parType as $type)
            <article class="carte p-5">
                <p class="micro muted">{{ $type['libelle'] }}</p>
                @if($type['nombre'])
                    <p class="chiffre text-3xl mt-2">{{ number_format($type['moyenne'], 0, ',', ' ') }} <span class="text-base muted">ms</span></p>
                    <p class="aide mt-1">95 % sous {{ number_format($type['p95'], 0, ',', ' ') }} ms · {{ $type['nombre'] }} mesure(s)</p>
                    @if($type['echecs'])<span class="badge b-alerte mt-2">{{ $type['echecs'] }} échec(s)</span>@endif
                @else
                    <p class="aide mt-3">Aucune mesure sur la période.</p>
                @endif
            </article>
        @endforeach
    </div>

    <div class="grid lg:grid-cols-[1fr_380px] gap-6 items-start">
        <section class="carte overflow-x-auto">
            <div class="p-5 border-b border-trait"><p class="micro">Classement</p><h2 class="text-lg mt-1">Les opérations les plus lentes</h2></div>
            <table class="tableau">
                <thead><tr><th>Opération</th><th class="text-right">Moyenne</th><th class="text-right">95 %</th><th class="text-right">Max</th><th class="text-right">Nombre</th></tr></thead>
                <tbody>
                @forelse($plusLentes as $ligne)
                    <tr>
                        <td><span class="block font-semibold">{{ $ligne['libelle'] }}</span><span class="aide">{{ $ligne['type'] }}</span></td>
                        <td class="chiffre text-right whitespace-nowrap">{{ number_format($ligne['moyenne'], 0, ',', ' ') }} ms</td>
                        <td class="chiffre text-right whitespace-nowrap {{ $ligne['p95'] > 2000 ? 'text-alerte' : '' }}">{{ number_format($ligne['p95'], 0, ',', ' ') }} ms</td>
                        <td class="chiffre text-right whitespace-nowrap">{{ number_format($ligne['max'], 0, ',', ' ') }} ms</td>
                        <td class="chiffre text-right">{{ $ligne['nombre'] }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5"><x-core::vide icone="eclair" texte="Aucune mesure pour l’instant." /></td></tr>
                @endforelse
                </tbody>
            </table>
        </section>
        <section class="carte">
            <div class="p-5 border-b border-trait"><p class="micro">Incidents</p><h2 class="text-lg mt-1">Derniers échecs</h2></div>
            @forelse($echecs as $echec)
                <div class="ligne text-sm">
                    <span class="flex-1 min-w-0"><span class="block font-semibold truncate">{{ $echec->libelle }}</span><span class="aide block">{{ $echec->created_at->format('d/m H:i') }} · {{ $echec->duree_ms }} ms{{ $echec->statut ? ' · code '.$echec->statut : '' }}</span></span>
                </div>
            @empty
                <div class="p-5"><p class="aide">Aucun échec sur la période.</p></div>
            @endforelse
        </section>
    </div>
</x-core::layouts.app>
