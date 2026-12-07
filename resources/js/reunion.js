import { EcouteContinue, garderEcranAllume, reconnaissanceDisponible } from './voix';

/** Envoi des phrases au serveur toutes les 20 secondes. */
const INTERVALLE_ENVOI = 20000;
/** Durée d'un morceau audio (transcription serveur). */
const DUREE_MORCEAU = 60000;
/** Phrases affichées à l'écran : la transcription complète reste sur le serveur. */
const PHRASES_AFFICHEES = 40;
/** Morceaux audio gardés en mémoire si le réseau est coupé (environ 15 minutes). */
const MORCEAUX_MAX = 15;

const jeton = () => document.querySelector('meta[name="csrf-token"]').content;

function choisirFormatAudio() {
    if (typeof MediaRecorder === 'undefined') return null;
    return ['audio/webm;codecs=opus', 'audio/webm', 'audio/ogg;codecs=opus', 'audio/mp4'].find((type) => MediaRecorder.isTypeSupported(type)) ?? '';
}

/**
 * Réunion en direct : Donald écoute pendant des heures, envoie la
 * transcription au serveur par petits lots (rien n'est perdu si la page se
 * recharge) et, si la transcription serveur est branchée, enregistre l'audio
 * par morceaux d'une minute.
 */
export function reunionDirecte({ id, urlSegments, urlAudio = null, debut, derniereSequence = 0, derniers = [] }) {
    const cle = `donald-reunion-${id}`;
    const debutMs = new Date(debut).getTime();
    let ecouteur = null;
    let libererEcran = null;
    let minuteurEnvoi = null;
    let chrono = null;
    let flux = null;
    let enregistreur = null;
    let minuteurMorceau = null;
    let attente = [];
    let morceaux = [];
    let envoiEnCours = false;
    let audioEnCours = false;
    let sequence = derniereSequence;

    const secondes = () => Math.max(0, Math.floor((Date.now() - debutMs) / 1000));
    const memoriser = () => {
        try {
            localStorage.setItem(cle, JSON.stringify(attente));
        } catch {
            // Stockage indisponible (navigation privée) : l'envoi régulier suffit.
        }
    };

    return {
        phrases: derniers,
        provisoire: '',
        etat: 'arret',
        duree: '0:00:00',
        nonEnvoyees: 0,
        morceauxEnAttente: 0,
        dernierEnvoi: '',
        erreur: '',
        disponible: reconnaissanceDisponible(),
        audio: Boolean(urlAudio),

        init() {
            try {
                attente = JSON.parse(localStorage.getItem(cle) || '[]');
            } catch {
                attente = [];
            }
            sequence = Math.max(sequence, ...attente.map((s) => s.sequence), 0);
            this.nonEnvoyees = attente.length;
            this.tic();
            chrono = setInterval(() => this.tic(), 1000);
            minuteurEnvoi = setInterval(() => this.envoyer(), INTERVALLE_ENVOI);
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'hidden') this.envoyer(true);
            });
            window.addEventListener('pagehide', () => this.envoyer(true));
            this.envoyer();
            this.demarrer();
        },

        tic() {
            const s = secondes();
            this.duree = `${Math.floor(s / 3600)}:${String(Math.floor((s % 3600) / 60)).padStart(2, '0')}:${String(s % 60).padStart(2, '0')}`;
        },

        demarrer() {
            if (!this.disponible) {
                this.erreur = 'La reconnaissance vocale n’est pas disponible sur ce navigateur : utilisez Chrome ou Edge.';
                return;
            }
            this.erreur = '';
            ecouteur = new EcouteContinue({
                surFinal: (texte) => this.ajouter(texte),
                surProvisoire: (texte) => (this.provisoire = texte),
                surEtat: (etat, code) => {
                    this.etat = etat;
                    if (etat === 'erreur') {
                        this.erreur = code === 'not-allowed' || code === 'service-not-allowed'
                            ? 'Micro refusé : autorisez-le dans le navigateur, puis cliquez sur « Reprendre ».'
                            : 'Micro indisponible : vérifiez qu’un micro est branché, puis cliquez sur « Reprendre ».';
                        this.arreterAudio();
                    }
                },
            });
            ecouteur.demarrer();
            libererEcran ??= garderEcranAllume();
            if (urlAudio) this.demarrerAudio();
        },

        pause() {
            ecouteur?.suspendre();
            this.arreterAudio();
            this.envoyer();
        },

        reprendre() {
            if (ecouteur && ecouteur.actif) {
                ecouteur.reprendre();
                if (urlAudio) this.demarrerAudio();
            } else {
                this.demarrer();
            }
        },

        ajouter(texte) {
            sequence += 1;
            const segment = { sequence, debut: secondes(), texte };
            attente.push(segment);
            memoriser();
            this.nonEnvoyees = attente.length;
            this.phrases.push({ texte, debut: segment.debut });
            if (this.phrases.length > PHRASES_AFFICHEES) this.phrases.splice(0, this.phrases.length - PHRASES_AFFICHEES);
            this.$nextTick(() => {
                const zone = this.$refs.fil;
                if (zone) zone.scrollTop = zone.scrollHeight;
            });
        },

        horodatage(s) {
            return `${Math.floor(s / 3600)}:${String(Math.floor((s % 3600) / 60)).padStart(2, '0')}:${String(s % 60).padStart(2, '0')}`;
        },

        /** Envoie les phrases en attente ; un lot renvoyé deux fois n'est enregistré qu'une fois. */
        async envoyer(avantDepart = false) {
            if (envoiEnCours || attente.length === 0) return true;
            envoiEnCours = true;
            const lot = attente.slice(0, 300);
            try {
                const reponse = await fetch(urlSegments, {
                    method: 'POST',
                    keepalive: avantDepart,
                    headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': jeton() },
                    body: JSON.stringify({ segments: lot }),
                });
                if (reponse.status === 409) {
                    attente = [];
                    memoriser();
                    window.location.reload();
                    return false;
                }
                if (!reponse.ok) throw new Error(String(reponse.status));
                const envoyees = new Set(lot.map((s) => s.sequence));
                attente = attente.filter((s) => !envoyees.has(s.sequence));
                memoriser();
                this.dernierEnvoi = new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
                return true;
            } catch {
                return false; // Nouvel essai au prochain envoi : les phrases restent en mémoire.
            } finally {
                envoiEnCours = false;
                this.nonEnvoyees = attente.length;
            }
        },

        async demarrerAudio() {
            if (enregistreur || !navigator.mediaDevices?.getUserMedia) return;
            const format = choisirFormatAudio();
            if (format === null) return;
            try {
                flux ??= await navigator.mediaDevices.getUserMedia({ audio: { echoCancellation: true, noiseSuppression: true } });
            } catch {
                this.audio = false;
                return;
            }
            this.audio = true;
            this.morceau(format);
        },

        /** Un enregistreur par minute : chaque morceau est un fichier audio complet, transcriptible seul. */
        morceau(format) {
            if (!flux) return;
            const debutMorceau = secondes();
            const morceauxAudio = [];
            const enregistrement = new MediaRecorder(flux, format ? { mimeType: format } : undefined);
            enregistrement.ondataavailable = (e) => e.data.size && morceauxAudio.push(e.data);
            enregistrement.onstop = () => {
                if (morceauxAudio.length) {
                    morceaux.push({ blob: new Blob(morceauxAudio, { type: enregistrement.mimeType || 'audio/webm' }), debut: debutMorceau, duree: Math.max(1, secondes() - debutMorceau) });
                    if (morceaux.length > MORCEAUX_MAX) morceaux.shift();
                    this.morceauxEnAttente = morceaux.length;
                    this.envoyerAudio();
                }
                if (enregistreur === enregistrement) {
                    enregistreur = null;
                    if (this.etat === 'ecoute') this.morceau(format);
                }
            };
            enregistreur = enregistrement;
            enregistrement.start();
            minuteurMorceau = setTimeout(() => enregistrement.state === 'recording' && enregistrement.stop(), DUREE_MORCEAU);
        },

        arreterAudio() {
            clearTimeout(minuteurMorceau);
            const enCours = enregistreur;
            enregistreur = null;
            if (enCours?.state === 'recording') enCours.stop();
        },

        async envoyerAudio() {
            if (audioEnCours || !urlAudio) return;
            audioEnCours = true;
            try {
                while (morceaux.length) {
                    const { blob, debut: debutMorceau, duree } = morceaux[0];
                    const formulaire = new FormData();
                    formulaire.append('audio', blob, `morceau.${blob.type.includes('mp4') ? 'mp4' : blob.type.includes('ogg') ? 'ogg' : 'webm'}`);
                    formulaire.append('debut', String(debutMorceau));
                    formulaire.append('duree', String(duree));
                    const reponse = await fetch(urlAudio, { method: 'POST', headers: { Accept: 'application/json', 'X-CSRF-TOKEN': jeton() }, body: formulaire });
                    if (!reponse.ok && reponse.status !== 422) break; // Réseau coupé : on réessaiera au prochain morceau.
                    morceaux.shift();
                    this.morceauxEnAttente = morceaux.length;
                }
            } catch {
                // Réessai au prochain morceau.
            } finally {
                audioEnCours = false;
            }
        },

        /** Termine : arrête l'écoute, envoie tout ce qui reste, puis demande le compte rendu. */
        async terminer(evenement) {
            const formulaire = evenement.target;
            if (!window.confirm('Terminer la réunion ? Donald rédigera le compte rendu.')) return;
            this.etat = 'fin';
            clearInterval(minuteurEnvoi);
            ecouteur?.arreter();
            this.arreterAudio();
            await new Promise((resolve) => setTimeout(resolve, 400));
            for (let essai = 0; essai < 5 && attente.length; essai++) {
                await this.envoyer();
            }
            const limite = Date.now() + 20000;
            while ((morceaux.length || audioEnCours) && Date.now() < limite) {
                await this.envoyerAudio();
                await new Promise((resolve) => setTimeout(resolve, 500));
            }
            libererEcran?.();
            flux?.getTracks().forEach((piste) => piste.stop());
            try {
                localStorage.removeItem(cle);
            } catch {
                // Rien à nettoyer.
            }
            formulaire.submit();
        },
    };
}

/**
 * Page du compte rendu en cours de rédaction : se recharge quand il est prêt.
 */
export function reunionAttente({ urlEtat, statut }) {
    return {
        init() {
            const minuteur = setInterval(async () => {
                try {
                    const reponse = await fetch(urlEtat, { headers: { Accept: 'application/json' } });
                    const donnees = await reponse.json();
                    if (donnees.statut !== statut) {
                        clearInterval(minuteur);
                        window.location.reload();
                    }
                } catch {
                    // Nouvel essai au prochain passage.
                }
            }, 10000);
        },
    };
}
