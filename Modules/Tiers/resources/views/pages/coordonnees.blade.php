<x-core::layouts.app titre="Coordonnées bancaires">
    <div class="max-w-xl">
        <x-core::titre :surtitre="$tiers->nomAffiche()" titre="Coordonnées bancaires" sous="Chiffrées en base (AES-256), jamais transmises à l'IA, affichées masquées ailleurs. Chaque consultation est journalisée." />
        <form method="POST" action="{{ route('tiers.coordonnees.update', $tiers) }}" class="carte p-6 flex flex-col gap-4" autocomplete="off">
            @csrf @method('PUT')
            <x-core::champ nom="coordonnees_bancaires" libelle="RIB, IBAN ou numéro Mobile Money" :valeur="$tiers->coordonnees_bancaires" aide="Lettres, chiffres, espaces et tirets." />
            <div class="flex justify-between gap-3">
                <a href="{{ route('tiers.show', $tiers) }}" class="btn btn-texte"><x-core::icone nom="retour" /> Retour</a>
                <button class="btn btn-noir"><x-core::icone nom="cadenas" /> Enregistrer</button>
            </div>
        </form>
    </div>
</x-core::layouts.app>
