<x-core::layouts.app titre="Coordonnées bancaires">
    <div class="max-w-xl">
        <x-core::titre surtitre="{{ $compte->libelle }}" titre="Coordonnées bancaires" sous="Chiffrées en base (AES-256), jamais transmises à l'IA, affichées masquées ailleurs. Chaque consultation est journalisée." />
        <form method="POST" action="{{ route('finances.comptes.coordonnees.update', $compte) }}" class="carte p-6 flex flex-col gap-4" autocomplete="off">
            @csrf @method('PUT')
            <x-core::champ nom="etablissement" libelle="Établissement (banque, opérateur Mobile Money)" :valeur="$compte->etablissement" />
            <x-core::champ nom="titulaire" libelle="Titulaire" :valeur="$compte->titulaire" />
            <x-core::champ nom="numero_compte" libelle="RIB, IBAN ou numéro de compte" :valeur="$compte->numero_compte" aide="Lettres, chiffres, espaces et tirets." />
            <div class="flex justify-between gap-3">
                <a href="{{ route('finances.index') }}" class="btn btn-texte"><x-core::icone nom="retour" /> Retour</a>
                <button class="btn btn-noir"><x-core::icone nom="cadenas" /> Enregistrer</button>
            </div>
        </form>
    </div>
</x-core::layouts.app>
