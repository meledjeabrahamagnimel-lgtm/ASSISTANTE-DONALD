<x-core::layouts.app :titre="$tiers->raison_sociale">
    <x-core::titre :surtitre="$tiers->type->libelle().($tiers->actif ? '' : ' · inactif')" :titre="$tiers->nomAffiche()" :sous="collect([$tiers->forme_juridique, $tiers->secteur, $tiers->ville, $tiers->pays])->filter()->implode(' · ')">
        <x-slot:actions>
            @if($lien = $tiers->lienWhatsApp())<a href="{{ $lien }}" target="_blank" rel="noopener" class="btn btn-blanc"><x-core::icone nom="message" /> WhatsApp</a>@endif
            @if($tiers->email)<a href="mailto:{{ $tiers->email }}" class="btn btn-blanc"><x-core::icone nom="mail" /> E-mail</a>@endif
            <a href="{{ route('tiers.edit', $tiers) }}" class="btn btn-noir"><x-core::icone nom="crayon" /> Modifier</a>
        </x-slot:actions>
    </x-core::titre>

    <div class="grid lg:grid-cols-[1fr_360px] gap-6 items-start">
        <div class="flex flex-col gap-6">
            <section class="carte">
                <div class="p-5 border-b border-trait flex items-center justify-between gap-3">
                    <div><p class="micro">Suivi du cabinet</p><h2 class="text-lg mt-1">Missions</h2></div>
                </div>
                @forelse($tiers->missions as $mission)
                    @include('tiers::partials.mission-ligne')
                @empty
                    <x-core::vide icone="dossier" texte="Aucune mission : comptabilité, fiscalité, audit… ajoutez ce que le cabinet suit pour ce client." />
                @endforelse
                <details id="nouvelle-mission" class="border-t border-trait" @if($errors->hasAny(['periodicite', 'statut', 'exercice', 'honoraires', 'prochaine_echeance'])) open @endif>
                    <summary class="p-5 cursor-pointer text-sm font-bold flex items-center gap-2"><x-core::icone nom="plus" taille="16" /> Ajouter une mission (comptabilité, fiscalité, audit…)</summary>
                    <form method="POST" action="{{ route('tiers.missions.store', $tiers) }}" class="px-5 pb-5 grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @csrf
                        @include('tiers::partials.mission-champs', ['mission' => null])
                        <div class="sm:col-span-2 lg:col-span-3 flex justify-end"><button class="btn btn-noir"><x-core::icone nom="plus" /> Ajouter la mission</button></div>
                    </form>
                </details>
            </section>

            <form method="POST" action="{{ route('tiers.interactions.store', $tiers) }}" class="carte p-5 grid sm:grid-cols-[150px_150px_1fr] gap-3 items-end">
                @csrf
                <x-core::champ nom="date" libelle="Date" type="date" :valeur="now()->toDateString()" requis />
                <x-core::champ nom="nature" libelle="Nature" :options="\Modules\Tiers\Models\Tiers::NATURES" requis />
                <x-core::champ nom="resume" libelle="Résumé" requis placeholder="Relance devis, RDV fixé au…" />
                <x-core::champ nom="montant" libelle="Montant (FCFA)" type="number" min="0" />
                <div class="sm:col-span-2 flex justify-end"><button class="btn btn-noir"><x-core::icone nom="plus" /> Noter l'échange</button></div>
            </form>

            <section class="carte">
                <div class="p-5 border-b border-trait flex items-center justify-between"><div><p class="micro">Historique</p><h2 class="text-lg mt-1">Échanges</h2></div>@if($cumul)<span class="chiffre text-sm">Factures et paiements : @fcfa($cumul)</span>@endif</div>
                @forelse($tiers->interactions as $i)
                    <div class="ligne text-sm">
                        <span class="badge b-contour w-24 justify-center">{{ \Modules\Tiers\Models\Tiers::NATURES[$i->nature] ?? $i->nature }}</span>
                        <span class="flex-1 min-w-0">{{ $i->resume }}@if($i->montant) <b class="chiffre">· @fcfa($i->montant)</b>@endif</span>
                        <span class="aide whitespace-nowrap">{{ $i->date?->format('d/m/Y') }}</span>
                    </div>
                @empty
                    <x-core::vide icone="journal" texte="Aucun échange noté." />
                @endforelse
            </section>
        </div>

        <aside class="flex flex-col gap-6">
            <section class="carte p-5">
                <p class="micro">Coordonnées</p>
                <dl class="mt-3 grid grid-cols-[110px_1fr] gap-y-2 text-sm">
                    @foreach(['Interlocuteur' => trim($tiers->contact_nom.' '.($tiers->contact_fonction ? '· '.$tiers->contact_fonction : '')), 'Téléphone' => $tiers->telephone, 'WhatsApp' => $tiers->whatsapp, 'E-mail' => $tiers->email, 'Adresse' => $tiers->adresse, 'RCCM' => $tiers->rccm, 'NCC' => $tiers->ncc, 'Régime' => $tiers->regimeFiscal(), 'Clôture' => $tiers->clotureExercice(), 'Paiement' => $tiers->delai_paiement !== null ? $tiers->delai_paiement.' jours' : null] as $libelle => $valeur)
                        @if(filled($valeur))<dt class="muted">{{ $libelle }}</dt><dd class="break-words">{{ $valeur }}</dd>@endif
                    @endforeach
                    @if($tiers->site_web)<dt class="muted">Site</dt><dd class="break-words"><a href="{{ $tiers->site_web }}" target="_blank" rel="noopener noreferrer">{{ $tiers->site_web }}</a></dd>@endif
                </dl>
                <a href="{{ route('tiers.coordonnees', $tiers) }}" class="mt-4 flex items-center gap-2 text-xs font-bold text-black no-underline"><x-core::icone nom="cadenas" taille="14" /> {{ $tiers->coordonneesMasquees() ?? 'Coordonnées bancaires' }}</a>
            </section>
            @if($tiers->notes)
                <section class="carte p-5"><p class="micro">Notes</p><p class="text-sm mt-2 whitespace-pre-line">{{ $tiers->notes }}</p></section>
            @endif
            <form method="POST" action="{{ route('tiers.destroy', $tiers) }}" data-confirmer="Supprimer définitivement la fiche {{ $tiers->raison_sociale }} et son historique ?">
                @csrf @method('DELETE')
                <button class="btn btn-texte btn-sm text-alerte w-full"><x-core::icone nom="poubelle" /> Supprimer la fiche</button>
            </form>
        </aside>
    </div>
</x-core::layouts.app>
