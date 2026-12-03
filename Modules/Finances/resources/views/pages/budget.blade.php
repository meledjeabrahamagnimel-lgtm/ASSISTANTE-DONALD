<x-core::layouts.app titre="Budget">
    <x-core::titre surtitre="Finances" titre="Exécution du budget" sous="Prévu, réalisé, écart. Vert ≤ 5 %, orange de 5 à 15 %, rouge au-delà (écarts défavorables)." />
    @include('finances::partials.onglets')
    <form class="flex flex-wrap gap-2 items-end mb-6">
        <x-core::champ nom="perimetre" libelle="Périmètre" :options="['cabinet' => 'Cabinet', 'perso' => 'Famille / perso']" :valeur="$perimetre" requis />
        <x-core::champ nom="mois" libelle="Mois" type="number" min="1" max="12" :valeur="$mois" requis />
        <x-core::champ nom="annee" libelle="Année" type="number" :valeur="$annee" requis />
        <button class="btn btn-blanc">Afficher</button>
    </form>
    <div class="grid lg:grid-cols-[1fr_340px] gap-6 items-start">
        <section class="carte overflow-x-auto">
            @if($lignes->isEmpty())
                <x-core::vide icone="plan" texte="Aucune prévision pour ce mois. Ajoutez vos postes à droite." />
            @else
                <table class="tableau">
                    <thead><tr><th></th><th>Poste</th><th class="text-right">Prévu</th><th class="text-right">Réalisé</th><th class="text-right">Écart</th></tr></thead>
                    <tbody>
                    @foreach($lignes as $ligne)
                        <tr>
                            <td><span class="feu feu-{{ $ligne['signal'] }}" title="{{ $ligne['signal'] }}"></span></td>
                            <td><b>{{ $ligne['poste'] }}</b><br><span class="aide">{{ $ligne['sens'] === 'encaissement' ? 'Encaissement' : 'Décaissement' }}</span></td>
                            <td class="text-right chiffre">@fcfa($ligne['prevu'])</td>
                            <td class="text-right chiffre">@fcfa($ligne['realise'])</td>
                            <td class="text-right chiffre">@fcfa($ligne['ecart'], true)<br><span class="aide">{{ $ligne['pourcentage'] > 0 ? '+' : '' }}{{ $ligne['pourcentage'] }} %</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </section>
        <form method="POST" action="{{ route('finances.budget.store') }}" class="carte p-6 flex flex-col gap-4" x-data="{ sens: 'decaissement' }">
            @csrf
            <h2 class="text-lg">Prévoir un poste</h2>
            <input type="hidden" name="perimetre" value="{{ $perimetre }}"><input type="hidden" name="annee" value="{{ $annee }}"><input type="hidden" name="mois" value="{{ $mois }}">
            <x-core::champ nom="sens" libelle="Sens" :options="['decaissement' => 'Décaissement', 'encaissement' => 'Encaissement']" requis />
            <x-core::champ nom="poste" libelle="Poste" list="postes-budget" requis />
            <datalist id="postes-budget">@foreach(\Modules\Finances\Enums\Postes::pour($perimetre) as $p)<option value="{{ $p }}">@endforeach</datalist>
            <x-core::champ nom="montant_prevu" libelle="Montant prévu (FCFA)" type="number" min="0" requis />
            <button class="btn btn-noir"><x-core::icone nom="check" /> Enregistrer</button>
        </form>
    </div>
</x-core::layouts.app>
