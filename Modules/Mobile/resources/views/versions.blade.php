<x-core::layouts.app titre="Application mobile">
    <x-core::titre surtitre="Super administration" titre="Application mobile" sous="Déposez chaque nouvelle version de l'APK : le lien public la propose aussitôt, et l'application signale la mise à jour.">
        <x-slot:actions><a href="{{ route('mobile.telecharger') }}" target="_blank" rel="noopener" class="btn btn-blanc"><x-core::icone nom="oeil" /> Page de téléchargement</a></x-slot:actions>
    </x-core::titre>
    @include('administration::partials.onglets')

    <div class="grid xl:grid-cols-[minmax(0,1fr)_380px] gap-6 items-start">
        <div class="flex flex-col gap-6">
            <section class="carte">
                <div class="p-5 border-b border-trait"><p class="micro">Lien à partager</p><p class="font-mono text-sm mt-1 break-all">{{ route('mobile.telecharger') }}</p></div>
                @forelse($versions as $version)
                    <div class="ligne text-sm flex-wrap md:flex-nowrap">
                        <span class="badge {{ $version->publiee ? 'b-or' : 'b-contour' }} w-24 justify-center">v{{ $version->version }}</span>
                        <span class="flex-1 min-w-[160px]">
                            <b>Code {{ $version->code_version }}</b>@if($version->obligatoire) <span class="badge b-noir text-[11px]">Obligatoire</span>@endif
                            <span class="aide block">{{ $version->tailleLisible() }} · {{ $version->telechargements }} téléchargement(s) · {{ $version->created_at->translatedFormat('j M Y') }}</span>
                        </span>
                        <span class="flex items-center gap-2 shrink-0 ml-auto">
                            <form method="POST" action="{{ route('mobile.versions.basculer', $version) }}">@csrf<button class="btn btn-blanc btn-sm">{{ $version->publiee ? 'Retirer' : 'Publier' }}</button></form>
                            <form method="POST" action="{{ route('mobile.versions.destroy', $version) }}" data-confirmer="Supprimer la version {{ $version->version }} et son fichier ?">@csrf @method('DELETE')<button class="btn btn-texte btn-sm" aria-label="Supprimer"><x-core::icone nom="poubelle" taille="16" /></button></form>
                        </span>
                    </div>
                @empty
                    <x-core::vide icone="telephone" texte="Aucune version déposée." />
                @endforelse
            </section>

            <section class="carte">
                <div class="p-5 border-b border-trait"><p class="micro">Sécurité</p><h2 class="text-lg mt-1">Appareils connectés</h2></div>
                @forelse($appareils as $appareil)
                    <div class="ligne text-sm">
                        <span class="avatar-carre"><x-core::icone nom="telephone" taille="16" /></span>
                        <span class="flex-1 min-w-0"><b>{{ $appareil->appareil }}</b><span class="aide block">{{ $appareil->utilisateur?->name }} · vu {{ $appareil->derniere_utilisation_at?->diffForHumans() ?? 'jamais' }}</span></span>
                        <form method="POST" action="{{ route('mobile.versions.appareils.revoquer', $appareil) }}" data-confirmer="Déconnecter {{ $appareil->appareil }} ?">@csrf @method('DELETE')<button class="btn btn-texte btn-sm">Déconnecter</button></form>
                    </div>
                @empty
                    <x-core::vide icone="telephone" texte="Aucun appareil connecté." />
                @endforelse
            </section>
        </div>

        <form method="POST" action="{{ route('mobile.versions.store') }}" enctype="multipart/form-data" class="carte p-6 flex flex-col gap-4">
            @csrf
            <h2 class="text-lg">Déposer une version</h2>
            <x-core::champ nom="version" libelle="Version" :requis="true" placeholder="1.0.0" />
            <x-core::champ nom="code_version" libelle="Code de version (versionCode)" type="number" :requis="true" min="1" aide="Entier croissant, identique à celui du build Android." />
            <x-core::champ nom="notes" libelle="Nouveautés" type="textarea" rows="3" />
            <label class="champ">
                <span class="etiquette">Fichier APK</span>
                <input type="file" name="apk" accept=".apk,application/vnd.android.package-archive" required class="saisie {{ $errors->has('apk') ? 'erreur' : '' }}">
                @error('apk')<span class="aide erreur">{{ $message }}</span>@else<span class="aide">{{ $tailleMax }} Mo maximum.</span>@enderror
            </label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="obligatoire" value="1" class="accent-black w-4 h-4"> Mise à jour obligatoire</label>
            <div class="flex justify-end"><button class="btn btn-noir btn-sm"><x-core::icone nom="plus" /> Publier</button></div>
        </form>
    </div>
</x-core::layouts.app>
