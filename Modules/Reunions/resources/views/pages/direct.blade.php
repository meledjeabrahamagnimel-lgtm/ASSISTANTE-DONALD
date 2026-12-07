<x-core::layouts.app :titre="$reunion->titre">
    <div x-data="reunionDirecte({
            id: @js($reunion->id),
            urlSegments: @js(route('reunions.segments', $reunion)),
            urlAudio: @js($reunion->mode_transcription === 'serveur' ? route('reunions.audio', $reunion) : null),
            debut: @js($reunion->debut_at->toIso8601String()),
            derniereSequence: @js($derniereSequence),
            derniers: @js($derniersSegments->map(fn ($s) => ['texte' => $s->texte, 'debut' => $s->debut_seconde])),
         })">
        <x-core::titre surtitre="Réunion en cours" :titre="$reunion->titre" :sous="$reunion->pole->libelle().($reunion->participants ? ' · '.$reunion->participants : '')">
            <x-slot:actions>
                <form method="POST" action="{{ route('reunions.terminer', $reunion) }}" @submit.prevent="terminer($event)">
                    @csrf
                    <button class="btn btn-noir" :disabled="etat === 'fin'"><x-core::icone nom="check" /> <span x-text="etat === 'fin' ? 'Envoi des dernières notes…' : 'Terminer et rédiger le compte rendu'">Terminer et rédiger le compte rendu</span></button>
                </form>
            </x-slot:actions>
        </x-core::titre>

        <section class="carte mb-4 p-4 flex flex-wrap items-center gap-3" role="status">
            <span class="feu" :class="etat === 'ecoute' ? 'feu-vert' : (etat === 'erreur' ? 'feu-rouge' : 'feu-orange')"></span>
            <b x-text="{ ecoute: 'Donald écoute', pause: 'En pause', erreur: 'Micro coupé', arret: 'Micro fermé', fin: 'Terminée' }[etat] || 'Micro fermé'">Micro fermé</b>
            <span class="font-display font-extrabold text-xl tabular-nums" x-text="duree">0:00:00</span>
            <span class="aide" x-text="audio ? 'Transcription renforcée (navigateur + serveur)' : 'Transcription par le navigateur'"></span>
            <span class="aide ml-auto">
                <span x-show="nonEnvoyees > 0" x-text="nonEnvoyees + ' phrase(s) en attente d’envoi'"></span>
                <span x-show="nonEnvoyees === 0 && dernierEnvoi" x-text="'Tout est enregistré · ' + dernierEnvoi"></span>
                <span x-show="morceauxEnAttente > 0" x-text="' · ' + morceauxEnAttente + ' minute(s) d’audio à envoyer'"></span>
            </span>
            <button type="button" class="btn btn-blanc btn-sm" x-show="etat === 'ecoute'" @click="pause()">Pause</button>
            <button type="button" class="btn btn-or btn-sm" x-show="etat === 'pause' || etat === 'erreur' || etat === 'arret'" @click="reprendre()"><x-core::icone nom="micro" taille="15" /> Reprendre</button>
        </section>

        <p x-show="erreur" x-text="erreur" class="carte p-4 mb-4 text-alerte" x-cloak></p>

        <section class="carte flex flex-col h-[calc(100dvh-330px)] min-h-[320px] overflow-hidden">
            <div class="flex-1 overflow-y-auto p-4 md:p-6 flex flex-col gap-2 grille" x-ref="fil">
                <template x-if="phrases.length === 0">
                    <x-core::vide icone="micro" texte="Donald écoute. Les phrases reconnues s’afficheront ici ; la transcription complète est enregistrée au fur et à mesure." />
                </template>
                <template x-for="(phrase, index) in phrases" :key="index">
                    <p class="text-sm"><span class="aide tabular-nums mr-2" x-text="horodatage(phrase.debut)"></span><span x-text="phrase.texte"></span></p>
                </template>
                <p x-show="provisoire" class="text-sm muted italic" x-text="provisoire"></p>
            </div>
            <p class="aide p-3 border-t border-trait">Gardez cette page ouverte et l’appareil branché. Si la page se recharge, l’écoute reprend et rien n’est perdu. <a href="{{ route('reunions.transcription', $reunion) }}" class="underline">Voir toute la transcription</a></p>
        </section>
    </div>
</x-core::layouts.app>
