<x-core::layouts.app titre="Coffre de clés">
    <x-core::titre surtitre="Super administration" titre="Coffre de clés" sous="Toute clé non prévue dans « Connexions » (nouvelle API, partenaire, service tiers) s'ajoute ici, sans modifier le code. Chiffrée en base, jamais réaffichée." />
    @include('administration::partials.onglets')

    <div class="grid xl:grid-cols-[minmax(0,1fr)_380px] gap-6 items-start">
        <section class="carte p-0 overflow-hidden">
            @forelse($cles as $cle)
                <div class="flex items-center gap-4 px-6 py-4 border-b border-black/5 last:border-0">
                    <span class="avatar-carre"><x-core::icone nom="cle" /></span>
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold font-mono text-sm truncate">{{ $cle->nom }}</p>
                        <p class="aide truncate">{{ $cle->description ?: 'Sans description' }}</p>
                    </div>
                    <div class="text-right text-xs muted hidden sm:block">
                        <p class="flex items-center justify-end gap-1"><x-core::icone nom="cadenas" taille="12" /> ••••{{ $cle->apercu }}</p>
                        <p>{{ $cle->updated_at->translatedFormat('d M Y') }}@if($cle->auteur) · {{ $cle->auteur->name }}@endif</p>
                    </div>
                    <form method="POST" action="{{ route('admin.coffre.destroy', $cle) }}" data-confirmer="Supprimer définitivement la clé {{ $cle->nom }} ?">
                        @csrf @method('DELETE')
                        <button class="btn btn-texte btn-sm" aria-label="Supprimer {{ $cle->nom }}"><x-core::icone nom="poubelle" taille="16" /></button>
                    </form>
                </div>
            @empty
                <div class="p-10 text-center">
                    <span class="avatar-carre mx-auto mb-3"><x-core::icone nom="cle" /></span>
                    <p class="font-semibold">Le coffre est vide</p>
                    <p class="aide">Ajoutez une première clé avec le formulaire.</p>
                </div>
            @endforelse
        </section>

        <form method="POST" action="{{ route('admin.coffre.store') }}" class="carte p-6 flex flex-col gap-4" autocomplete="off">
            @csrf
            <h2 class="text-lg">Ajouter ou remplacer une clé</h2>
            <x-core::champ nom="nom" libelle="Nom technique" :requis="true" aide="Minuscules, chiffres et _ ; un nom existant remplace la clé." placeholder="ex. sendgrid_cle_api" maxlength="80" />
            <x-core::champ nom="description" libelle="À quoi sert-elle ?" placeholder="ex. Envoi d'e-mails transactionnels" maxlength="255" />
            <x-core::champ nom="valeur" libelle="Valeur secrète" type="password" :requis="true" autocomplete="new-password" />
            <p class="aide">Les développeurs la lisent par son nom : <code>Coffre::lire('nom')</code>.</p>
            <div class="flex justify-end"><button class="btn btn-noir btn-sm"><x-core::icone nom="cadenas" /> Ranger dans le coffre</button></div>
        </form>
    </div>
</x-core::layouts.app>
