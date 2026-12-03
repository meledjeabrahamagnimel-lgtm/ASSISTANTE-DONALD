<x-core::layouts.app titre="Plan de match">
    <div x-data="{ onglet: 'routines', formulaire: '' }">
        <x-core::titre surtitre="Réussir ma destinée" titre="Plan de match 2027" sous="Une pièce à la fois : une habitude ancre par domaine, trois projets actifs au plus, chaque projet avec sa prochaine action datée." />

        <div class="flex flex-wrap gap-2 mb-6">
            <button type="button" class="seg" :class="onglet === 'routines' && 'actif'" @click="onglet = 'routines'"><x-core::icone nom="flamme" taille="15" /> Routines</button>
            <button type="button" class="seg" :class="onglet === 'projets' && 'actif'" @click="onglet = 'projets'"><x-core::icone nom="eclair" taille="15" /> Projets</button>
            <button type="button" class="seg" :class="onglet === 'objectifs' && 'actif'" @click="onglet = 'objectifs'"><x-core::icone nom="plan" taille="15" /> Objectifs</button>
        </div>

        {{-- Routines --}}
        <div x-show="onglet === 'routines'" class="grid lg:grid-cols-[1fr_360px] gap-6 items-start">
            <section class="carte">
                @forelse($routines as $routine)
                    @include('plandematch::partials.routine')
                @empty
                    <x-core::vide icone="flamme" texte="Commencez par ce qui a déjà marché : natation, basket, prière matinale…" />
                @endforelse
            </section>
            <form method="POST" action="{{ route('plan.routines.store') }}" class="carte p-6 flex flex-col gap-4" x-data="{ frequence: 'quotidienne' }">
                @csrf
                <h2 class="text-lg">Nouvelle routine</h2>
                <x-core::champ nom="intitule" libelle="Habitude" requis placeholder="Natation" />
                <x-core::champ nom="pole" libelle="Domaine" :options="\Modules\Core\Enums\Pole::options()" valeur="sante" requis />
                <label class="champ"><span class="etiquette">Fréquence</span>
                    <select name="frequence" class="saisie" x-model="frequence"><option value="quotidienne">Quotidienne</option><option value="hebdomadaire">Hebdomadaire</option></select>
                </label>
                <div x-show="frequence === 'hebdomadaire'" class="flex flex-wrap gap-2">
                    @foreach([1 => 'Lun', 2 => 'Mar', 3 => 'Mer', 4 => 'Jeu', 5 => 'Ven', 6 => 'Sam', 7 => 'Dim'] as $n => $j)
                        <label class="seg"><input type="checkbox" name="jours[]" value="{{ $n }}" class="accent-black"> {{ $j }}</label>
                    @endforeach
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <x-core::champ nom="heure_debut" libelle="Début" type="time" />
                    <x-core::champ nom="heure_fin" libelle="Fin" type="time" />
                </div>
                <p class="aide">Une seule routine en test à la fois ; la suivante s'active après 30 jours de chaîne tenue.</p>
                <button class="btn btn-noir"><x-core::icone nom="plus" /> Ajouter</button>
            </form>
        </div>

        {{-- Projets --}}
        <div x-cloak x-show="onglet === 'projets'" class="grid lg:grid-cols-[1fr_360px] gap-6 items-start">
            <section class="carte">
                @forelse($projets as $projet)
                    <div class="ligne items-start" x-data="{ edition: false }">
                        <span class="feu mt-2 {{ ['vert' => 'feu-vert', 'orange' => 'feu-orange', 'rouge' => 'feu-rouge'][$projet->signal()] ?? 'bg-trait' }}"></span>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold">{{ $projet->intitule }}</p>
                            <div class="flex flex-wrap items-center gap-2 mt-1 text-xs muted">
                                <x-core::pole :pole="$projet->pole" /><span class="badge">{{ \Modules\PlanDeMatch\Models\Projet::ETATS[$projet->etat] }}</span>
                                @if($projet->prochaine_action)<span>→ {{ $projet->prochaine_action }} @if($projet->prochaine_action_le)({{ $projet->prochaine_action_le->translatedFormat('j M') }})@endif</span>@elseif($projet->etat === 'actif')<span class="text-attention font-bold">Sans prochaine action datée</span>@endif
                            </div>
                            <form x-cloak x-show="edition" method="POST" action="{{ route('plan.projets.update', $projet) }}" class="grid sm:grid-cols-2 gap-3 mt-3">
                                @csrf @method('PUT')
                                <x-core::champ nom="prochaine_action" libelle="Prochaine action" :valeur="$projet->prochaine_action" />
                                <x-core::champ nom="prochaine_action_le" libelle="Date" type="date" :valeur="$projet->prochaine_action_le?->toDateString()" />
                                <x-core::champ nom="etat" libelle="État" :options="\Modules\PlanDeMatch\Models\Projet::ETATS" :valeur="$projet->etat" requis />
                                <x-core::champ nom="raison" libelle="Raison du changement" placeholder="Méthode ou objectif ? Sur quels faits ?" />
                                <div class="sm:col-span-2 flex justify-end"><button class="btn btn-noir btn-sm">Enregistrer</button></div>
                            </form>
                        </div>
                        <button type="button" class="btn btn-texte btn-sm btn-icone" @click="edition = !edition" aria-label="Modifier"><x-core::icone nom="crayon" taille="15" /></button>
                    </div>
                @empty
                    <x-core::vide icone="eclair" texte="Aucun projet. Un objectif sans action datée reste un souhait." />
                @endforelse
            </section>
            <form method="POST" action="{{ route('plan.projets.store') }}" class="carte p-6 flex flex-col gap-4">
                @csrf
                <h2 class="text-lg">Nouveau projet</h2>
                <x-core::champ nom="intitule" libelle="Projet" requis placeholder="Terrains de Bonoua" />
                <x-core::champ nom="pole" libelle="Domaine" :options="\Modules\Core\Enums\Pole::options()" requis />
                <x-core::champ nom="prochaine_action" libelle="Prochaine action" />
                <x-core::champ nom="prochaine_action_le" libelle="Date de la prochaine action" type="date" />
                <x-core::champ nom="etat" libelle="État" :options="\Modules\PlanDeMatch\Models\Projet::ETATS" valeur="idee" requis />
                <button class="btn btn-noir"><x-core::icone nom="plus" /> Ajouter</button>
            </form>
        </div>

        {{-- Objectifs --}}
        <div x-cloak x-show="onglet === 'objectifs'" class="grid lg:grid-cols-[1fr_360px] gap-6 items-start">
            <div class="grid sm:grid-cols-2 gap-4">
                @forelse($objectifs as $pole => $liste)
                    <section class="carte p-5">
                        <x-core::pole :pole="$pole" />
                        @foreach($liste as $objectif)
                            <p class="font-bold mt-3">{{ $objectif->intitule }}</p>
                            <p class="aide">{{ $objectif->indicateur }} @if($objectif->echeance)· {{ $objectif->echeance->translatedFormat('j M Y') }}@endif · {{ \Modules\PlanDeMatch\Models\Objectif::ETATS[$objectif->etat] }}</p>
                        @endforeach
                    </section>
                @empty
                    <div class="carte sm:col-span-2"><x-core::vide icone="plan" texte="Un objectif 2027 par domaine : une phrase et un indicateur mesurable." /></div>
                @endforelse
            </div>
            <form method="POST" action="{{ route('plan.objectifs.store') }}" class="carte p-6 flex flex-col gap-4">
                @csrf
                <h2 class="text-lg">Nouvel objectif</h2>
                <x-core::champ nom="pole" libelle="Domaine" :options="\Modules\Core\Enums\Pole::options()" requis />
                <x-core::champ nom="intitule" libelle="Objectif" requis placeholder="Épargner chaque mois" />
                <x-core::champ nom="indicateur" libelle="Indicateur" placeholder="X FCFA versés le 5 du mois" />
                <x-core::champ nom="echeance" libelle="Échéance" type="date" />
                <button class="btn btn-noir"><x-core::icone nom="plus" /> Ajouter</button>
            </form>
        </div>
    </div>
</x-core::layouts.app>
