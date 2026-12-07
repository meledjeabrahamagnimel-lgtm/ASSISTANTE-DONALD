<x-core::layouts.app titre="Donald">
    <div class="grid lg:grid-cols-[260px_1fr] gap-6 items-start"
         x-data="donaldeDiscussion({ urlEnvoyer: @js(route('assistant.envoyer')), urlVoix: @js(route('assistant.voix')), conversation: @js($conversation?->id), messages: @js($messages) })">

        <aside class="hidden lg:flex flex-col gap-2 sticky top-24">
            <a href="{{ route('assistant.index') }}" class="btn btn-noir"><x-core::icone nom="plus" /> Nouvelle discussion</a>
            <p class="micro mt-4 mb-1">Récentes</p>
            @forelse($conversations as $c)
                <a href="{{ route('assistant.index', ['conversation' => $c->id]) }}" class="navbtn !font-semibold truncate {{ $conversation?->id === $c->id ? 'actif' : '' }}">
                    <x-core::icone :nom="$c->canal === 'whatsapp' ? 'message' : ($c->canal === 'rituel' ? 'soleil' : 'donalde')" taille="15" />
                    <span class="truncate">{{ $c->titre ?? 'Discussion' }}</span>
                </a>
            @empty
                <p class="aide">Aucune discussion.</p>
            @endforelse
        </aside>

        <section class="carte flex flex-col h-[calc(100dvh-210px)] md:h-[calc(100dvh-190px)] min-h-[420px] overflow-hidden">
            <header class="flex items-center gap-3 p-4 border-b border-trait">
                <span class="avatar !w-11 !h-11 lingot"><x-core::icone nom="donalde" /></span>
                <div class="flex-1 min-w-0">
                    <p class="font-display font-extrabold leading-tight">Donald</p>
                    <p class="aide flex items-center gap-1.5">
                        <span class="feu {{ $moteurPret ? 'feu-vert' : 'feu-orange' }}"></span>
                        {{ $moteurPret ? 'Prête' : 'Moteur à brancher (clé API)' }} · {{ $voixClonee ? 'voix clonée' : 'voix du navigateur' }}
                    </p>
                </div>
                <button type="button" class="btn btn-texte btn-icone" @click="voixActive = !voixActive" :aria-label="voixActive ? 'Couper la voix' : 'Activer la voix'">
                    <template x-if="voixActive"><x-core::icone nom="son" /></template>
                    <template x-if="!voixActive"><x-core::icone nom="muet" /></template>
                </button>
                <a href="{{ route('assistant.index') }}" class="btn btn-texte btn-icone lg:hidden" aria-label="Nouvelle discussion"><x-core::icone nom="plus" /></a>
            </header>

            <div class="flex-1 overflow-y-auto p-4 md:p-6 flex flex-col gap-3 grille" x-ref="fil">
                <template x-if="messages.length === 0">
                    <div class="m-auto text-center max-w-md flex flex-col items-center gap-4 py-8">
                        <span class="script text-6xl">Donald</span>
                        <p class="muted">Dites-moi ce que vous avez à faire, je le range au bon endroit. Je peux aussi rédiger vos courriers.</p>
                        <div class="flex flex-wrap justify-center gap-2">
                            @foreach(['Qu\'est-ce que j\'ai aujourd\'hui ?', 'RDV banque NSIA jeudi 10h', 'J\'ai payé 25 000 de carburant en caisse', 'Rédige une relance courtoise pour une facture impayée'] as $suggestion)
                                <button type="button" class="seg max-w-full whitespace-normal text-left h-auto py-2" @click="envoyer(@js($suggestion))">{{ $suggestion }}</button>
                            @endforeach
                        </div>
                    </div>
                </template>

                <template x-for="(message, index) in messages" :key="index">
                    <div class="flex flex-col gap-2" :class="message.role === 'user' ? 'items-end' : 'items-start'">
                        <div class="bulle" :class="message.role === 'user' ? 'bulle-moi' : 'bulle-donalde'" x-text="message.contenu"></div>
                        <template x-if="message.actions && message.actions.length">
                            <div class="flex flex-col gap-1.5 max-w-[88%]">
                                <template x-for="action in message.actions">
                                    <div class="flex flex-wrap items-center gap-2 text-xs">
                                        <span class="badge" :class="action.ok ? 'b-ok' : 'b-attention'">
                                            <span x-text="action.ok ? '✓' : '!'"></span><span x-text="action.resume || action.outil"></span>
                                        </span>
                                        <template x-if="action.lien"><a :href="action.lien" class="font-bold underline decoration-or decoration-2 underline-offset-2">Voir</a></template>
                                        <template x-for="bouton in action.boutons"><a :href="bouton.url" target="_blank" rel="noopener" class="btn btn-noir btn-sm" x-text="bouton.libelle"></a></template>
                                    </div>
                                </template>
                            </div>
                        </template>
                        <template x-if="message.role === 'assistant'">
                            <button type="button" class="aide inline-flex items-center gap-1 hover:text-black" @click="relire(message.contenu)"><x-core::icone nom="son" taille="13" /> Écouter</button>
                        </template>
                    </div>
                </template>

                <div x-show="envoiEnCours" class="bulle bulle-donalde inline-flex items-center gap-2"><span class="onde text-or-brun"><i></i><i></i><i></i><i></i></span> Donald réfléchit…</div>
                <div x-show="ecoute && mainsLibres" class="bulle bulle-moi opacity-70" x-text="transcription || 'Je vous écoute…'"></div>
            </div>

            <div x-cloak x-show="ecoute || erreurMicro" class="px-4 py-2 border-t border-trait flex items-center gap-3 text-sm bg-or-pale" role="status">
                <template x-if="ecoute">
                    <span class="flex items-center gap-2 flex-1 min-w-0">
                        <span class="feu" :class="etatMicro === 'ecoute' ? 'feu-vert' : 'feu-orange'"></span>
                        <b x-text="mainsLibres ? 'Mains libres' : 'Micro ouvert'"></b>
                        <span class="aide" x-text="duree"></span>
                        <span class="aide truncate" x-show="etatMicro === 'pause'">· en pause pendant que Donald parle</span>
                        <span class="aide truncate" x-show="etatMicro === 'ecoute' && !mainsLibres">· parlez : le texte s’écrit dans votre message, relisez puis envoyez</span>
                        <span class="aide truncate" x-show="etatMicro === 'ecoute' && mainsLibres">· envoi automatique après une pause</span>
                    </span>
                </template>
                <span x-show="erreurMicro" class="flex-1 text-alerte" x-text="erreurMicro"></span>
                <button type="button" x-show="ecoute" class="btn btn-noir btn-sm" @click="arreterMicro()"><x-core::icone nom="fermer" taille="14" /> Arrêter</button>
            </div>

            <form class="p-3 border-t border-trait flex items-end gap-2 bg-white" @submit.prevent="envoyer()">
                <button type="button" x-show="micro" class="micro-btn !w-12 !h-12 flex-none" :class="ecoute && 'ecoute'" @click="dicter()" :aria-label="ecoute ? 'Fermer le micro' : 'Dicter un message'" aria-label="Dicter un message"><x-core::icone nom="micro" /></button>
                <textarea x-model="saisie" rows="1" class="saisie !min-h-[48px] !py-3 resize-none flex-1" placeholder="Écrivez ou dictez à Donald…"
                          @keydown.enter.prevent="if (!$event.shiftKey) envoyer()" maxlength="4000"></textarea>
                <button class="btn btn-or btn-icone !w-12 !h-12 flex-none" :disabled="envoiEnCours || !saisie.trim()" aria-label="Envoyer"><x-core::icone nom="envoyer" /></button>
            </form>
            <div class="px-3 pb-3 -mt-1 flex items-center justify-between gap-2 bg-white" x-show="micro">
                <button type="button" class="seg !min-h-[34px] text-xs" :class="mainsLibres && 'actif'" @click="basculerMainsLibres()"
                        title="Mode conversation : chaque phrase est envoyée automatiquement à Donald après une pause de 2 secondes, et elle répond à voix haute.">
                    <x-core::icone nom="telephone" taille="14" /> <span x-text="mainsLibres ? 'Mains libres activé · envoi automatique' : 'Conversation mains libres (envoi automatique)'"></span>
                </button>
                <span class="aide">Elle propose, vous validez.</span>
            </div>
        </section>
    </div>
</x-core::layouts.app>
