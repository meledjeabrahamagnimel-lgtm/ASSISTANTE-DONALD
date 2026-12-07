{{-- Pastille « Réunion en cours » : visible sur toutes les pages sauf celle de la réunion. --}}
<div x-data x-init="$store.reunion.connaitre(@js($reunionEnCours?->configurationEnregistreur()))"
     x-effect="document.documentElement.classList.toggle('avec-pastille', Boolean($store.reunion.reunion && !$store.reunion.surPage))">
    <template x-if="$store.reunion.reunion && !$store.reunion.surPage">
        <div class="pastille-reunion" role="status" aria-live="polite">
            <span class="point-enregistrement" x-show="$store.reunion.etat === 'ecoute'"></span>
            <span class="feu feu-orange" x-show="$store.reunion.etat !== 'ecoute'"></span>
            <a :href="$store.reunion.reunion.urlPage" class="min-w-0 truncate">
                <b>Réunion en cours</b> · <span class="tabular-nums" x-text="$store.reunion.duree"></span>
                <span x-show="$store.reunion.etat === 'pause'"> · en pause</span>
                <span x-show="$store.reunion.etat === 'arret' || $store.reunion.etat === 'erreur'"> · micro fermé</span>
            </a>
            <button type="button" class="btn btn-blanc btn-sm !min-h-[32px]" x-show="$store.reunion.etat === 'ecoute'" @click="$store.reunion.pause()">
                <x-core::icone nom="pause" taille="13" /> Pause
            </button>
            <button type="button" class="btn btn-or btn-sm !min-h-[32px]" x-show="['arret', 'pause', 'erreur'].includes($store.reunion.etat)" @click="$store.reunion.reprendre()">
                <x-core::icone nom="micro" taille="14" /> Reprendre l’écoute
            </button>
            <button type="button" class="btn btn-sm !min-h-[32px] bg-white/15 text-white hover:bg-white/25" x-show="$store.reunion.etat !== 'fin'" @click="$store.reunion.terminer()">
                <x-core::icone nom="stop" taille="13" /> Terminer
            </button>
            <span class="text-xs pr-2" x-show="$store.reunion.etat === 'fin'">Envoi des dernières notes…</span>
        </div>
    </template>
</div>
