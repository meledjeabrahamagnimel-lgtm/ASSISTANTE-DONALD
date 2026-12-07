import { EcouteContinue, garderEcranAllume, parler, arreterParole, reconnaissanceDisponible } from './voix';

/** Silence (ms) après lequel, en mains libres, la phrase est envoyée à Donald. */
const SILENCE_ENVOI = 2000;

/**
 * Composant Alpine de l'écran « Discussion avec Donald ».
 * Texte et voix : le micro reste ouvert jusqu'à ce que vous l'arrêtiez, et le
 * mode mains libres permet une conversation de plusieurs heures.
 */
export default ({ urlEnvoyer, urlVoix, conversation = null, messages = [] }) => {
    // Hors de l'état réactif d'Alpine : objets techniques du micro.
    let ecouteur = null;
    let libererEcran = null;
    let chrono = null;
    let minuteurSilence = null;
    let phrase = '';

    return {
        messages,
        conversation,
        saisie: '',
        envoiEnCours: false,
        ecoute: false,
        etatMicro: 'arret',
        mainsLibres: false,
        voixActive: true,
        transcription: '',
        duree: '0:00',
        erreurMicro: '',
        micro: reconnaissanceDisponible(),

        init() {
            this.$nextTick(() => this.defiler());
            window.addEventListener('beforeunload', () => this.arreterMicro());
        },

        defiler() {
            const zone = this.$refs.fil;
            if (zone) zone.scrollTop = zone.scrollHeight;
        },

        async envoyer(texte = null) {
            const message = (texte ?? this.saisie).trim();
            if (!message || this.envoiEnCours) return;
            // Envoi manuel pendant une dictée : le micro se ferme (rien n'est envoyé sans votre clic).
            if (texte === null && this.ecoute && !this.mainsLibres) this.arreterMicro();
            if (texte === null) this.saisie = '';
            this.messages.push({ role: 'user', contenu: message });
            this.envoiEnCours = true;
            this.$nextTick(() => this.defiler());

            try {
                const reponse = await fetch(urlEnvoyer, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ message, conversation: this.conversation }),
                });
                const donnees = await reponse.json();
                if (!reponse.ok) throw new Error(donnees.message || 'Erreur');
                this.conversation = donnees.conversation;
                this.messages.push({ role: 'assistant', contenu: donnees.reponse, actions: donnees.actions || [] });
                this.$nextTick(() => this.defiler());
                if (this.voixActive) await this.dire(donnees.reponse);
            } catch (erreur) {
                this.messages.push({ role: 'assistant', contenu: "Je n'ai pas pu traiter la demande : " + erreur.message, erreur: true });
            } finally {
                this.envoiEnCours = false;
                this.$nextTick(() => this.defiler());
            }
        },

        /** Donald parle : le micro se met en pause pour ne pas s'entendre, puis reprend. */
        async dire(texte) {
            ecouteur?.suspendre();
            try {
                await parler(texte, urlVoix);
            } finally {
                ecouteur?.reprendre();
            }
        },

        /**
         * Bouton micro : dictée continue écrite en direct dans la zone de saisie
         * (texte provisoire visible pendant que vous parlez). Rien n'est envoyé :
         * vous relisez, corrigez, puis cliquez sur Envoyer. Le micro reste
         * ouvert jusqu'au prochain clic.
         */
        dicter() {
            if (!this.micro) return;
            if (this.ecoute) {
                this.arreterMicro();
                return;
            }
            let avantProvisoire = null;
            const joindre = (debut, suite) => [debut, suite].filter((t) => t && t.trim()).join(debut && /\s$/.test(debut) ? '' : ' ');
            this.ouvrirMicro({
                surFinal: (texte) => {
                    this.saisie = joindre(avantProvisoire ?? this.saisie, texte);
                    avantProvisoire = null;
                },
                surProvisoire: (provisoire) => {
                    if (avantProvisoire === null) avantProvisoire = this.saisie;
                    this.saisie = provisoire ? joindre(avantProvisoire, provisoire) : avantProvisoire;
                    if (!provisoire) avantProvisoire = null;
                },
            });
        },

        basculerMainsLibres() {
            if (this.mainsLibres) {
                this.arreterMicro();
                return;
            }
            this.arreterMicro();
            this.mainsLibres = true;
            this.voixActive = true;
            this.ouvrirMicro({
                surFinal: (texte) => {
                    phrase = `${phrase} ${texte}`.trim();
                    this.transcription = phrase;
                    this.programmerEnvoi();
                },
                surProvisoire: (provisoire) => {
                    if (provisoire) clearTimeout(minuteurSilence);
                    else this.programmerEnvoi();
                },
            });
        },

        programmerEnvoi() {
            clearTimeout(minuteurSilence);
            if (!phrase) return;
            minuteurSilence = setTimeout(async () => {
                if (this.envoiEnCours) {
                    this.programmerEnvoi();
                    return;
                }
                const texte = phrase;
                phrase = '';
                this.transcription = '';
                await this.envoyer(texte);
            }, SILENCE_ENVOI);
        },

        ouvrirMicro({ surFinal, surProvisoire = null }) {
            arreterParole();
            this.erreurMicro = '';
            this.transcription = '';
            phrase = '';
            const debut = Date.now();
            ecouteur = new EcouteContinue({
                surFinal,
                surProvisoire: (provisoire) => {
                    if (this.mainsLibres) this.transcription = `${phrase} ${provisoire}`.trim();
                    surProvisoire?.(provisoire);
                },
                surEtat: (etat, erreur) => {
                    this.etatMicro = etat;
                    if (etat === 'erreur') {
                        this.erreurMicro = erreur === 'not-allowed' || erreur === 'service-not-allowed'
                            ? 'Micro refusé : autorisez-le dans le navigateur (icône à gauche de l’adresse).'
                            : 'Micro indisponible sur cet appareil.';
                        this.arreterMicro(false);
                    }
                },
            });
            this.ecoute = true;
            ecouteur.demarrer();
            libererEcran = garderEcranAllume();
            chrono = setInterval(() => {
                const s = Math.floor((Date.now() - debut) / 1000);
                const h = Math.floor(s / 3600);
                const m = Math.floor((s % 3600) / 60);
                this.duree = (h ? `${h}:${String(m).padStart(2, '0')}` : `${m}`) + `:${String(s % 60).padStart(2, '0')}`;
            }, 1000);
        },

        arreterMicro(effacerErreur = true) {
            clearTimeout(minuteurSilence);
            clearInterval(chrono);
            ecouteur?.arreter();
            ecouteur = null;
            libererEcran?.();
            libererEcran = null;
            phrase = '';
            this.ecoute = false;
            this.mainsLibres = false;
            this.etatMicro = 'arret';
            this.transcription = '';
            this.duree = '0:00';
            if (effacerErreur === true) this.erreurMicro = '';
        },

        relire(texte) {
            this.dire(texte);
        },
    };
};
