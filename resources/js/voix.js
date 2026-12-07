/**
 * Voix de Donald : reconnaissance (je parle, elle transcrit) et synthèse
 * (elle répond à voix haute). La synthèse passe d'abord par le serveur
 * (voix clonée, ElevenLabs) puis retombe sur la voix française du navigateur.
 */
const Reconnaissance = window.SpeechRecognition || window.webkitSpeechRecognition;

export function reconnaissanceDisponible() {
    return Boolean(Reconnaissance);
}

/** Erreurs après lesquelles il est inutile de relancer l'écoute (micro refusé ou absent). */
const ERREURS_FATALES = ['not-allowed', 'service-not-allowed', 'audio-capture', 'language-not-supported'];

/**
 * Écoute continue : le micro reste ouvert jusqu'à ce que l'utilisateur
 * l'arrête, pendant des heures s'il le faut. Le navigateur coupe sa
 * reconnaissance après un silence ou une coupure réseau : elle est relancée
 * aussitôt, sans perdre la main.
 */
export class EcouteContinue {
    constructor({ langue = 'fr-FR', surFinal = () => {}, surProvisoire = () => {}, surEtat = () => {} } = {}) {
        this.langue = langue;
        this.surFinal = surFinal;
        this.surProvisoire = surProvisoire;
        this.surEtat = surEtat;
        this.actif = false;
        this.suspendu = false;
        this.reco = null;
        this.relance = null;
        this.echecsRapides = 0;
    }

    demarrer() {
        if (!Reconnaissance) {
            this.surEtat('erreur', 'indisponible');
            return;
        }
        this.actif = true;
        this.suspendu = false;
        this.lancer();
        this.surEtat('ecoute');
    }

    arreter() {
        this.actif = false;
        this.suspendu = false;
        clearTimeout(this.relance);
        this.couper();
        this.surProvisoire('');
        this.surEtat('arret');
    }

    /** Coupe l'écoute sans la terminer (pendant que Donald parle, ou pause demandée). */
    suspendre() {
        if (!this.actif || this.suspendu) return;
        this.suspendu = true;
        clearTimeout(this.relance);
        this.couper();
        this.surProvisoire('');
        this.surEtat('pause');
    }

    reprendre() {
        if (!this.actif || !this.suspendu) return;
        this.suspendu = false;
        this.echecsRapides = 0;
        this.lancer();
        this.surEtat('ecoute');
    }

    couper() {
        const reco = this.reco;
        this.reco = null;
        if (!reco) return;
        reco.onresult = null;
        reco.onerror = null;
        reco.onend = null;
        try {
            reco.abort();
        } catch {
            // Déjà arrêtée.
        }
    }

    lancer() {
        this.couper();
        const reco = new Reconnaissance();
        reco.lang = this.langue;
        reco.continuous = true;
        reco.interimResults = true;
        reco.maxAlternatives = 1;
        const debut = Date.now();

        reco.onresult = (evenement) => {
            let provisoire = '';
            for (let i = evenement.resultIndex; i < evenement.results.length; i++) {
                const resultat = evenement.results[i];
                if (resultat.isFinal) {
                    const texte = resultat[0].transcript.trim();
                    if (texte) this.surFinal(texte);
                } else {
                    provisoire += resultat[0].transcript;
                }
            }
            this.surProvisoire(provisoire.trim());
        };
        reco.onerror = (evenement) => {
            if (ERREURS_FATALES.includes(evenement.error)) {
                this.actif = false;
                this.couper();
                this.surEtat('erreur', evenement.error);
            }
            // « no-speech », « network », « aborted » : la relance se fait dans onend.
        };
        reco.onend = () => {
            if (this.reco !== reco) return;
            this.reco = null;
            if (!this.actif || this.suspendu) return;
            // Relance immédiate ; seulement si les coupures s'enchaînent (réseau), on espace un peu.
            this.echecsRapides = Date.now() - debut < 3000 ? this.echecsRapides + 1 : 0;
            const delai = this.echecsRapides > 2 ? Math.min(500 * this.echecsRapides, 3000) : 100;
            this.relance = setTimeout(() => this.actif && !this.suspendu && this.lancer(), delai);
        };

        this.reco = reco;
        try {
            reco.start();
        } catch {
            this.relance = setTimeout(() => this.actif && !this.suspendu && this.lancer(), 1000);
        }
    }
}

/**
 * Garde l'écran allumé tant que le micro est ouvert (sinon le téléphone se
 * met en veille et coupe l'écoute). Renvoie la fonction qui libère l'écran.
 */
export function garderEcranAllume() {
    let verrou = null;
    let actif = true;
    const demander = async () => {
        if (!actif || !('wakeLock' in navigator) || document.visibilityState !== 'visible') return;
        try {
            verrou = await navigator.wakeLock.request('screen');
        } catch {
            // Refusé (économie d'énergie) : l'écoute continue tant que l'écran reste allumé.
        }
    };
    const surVisibilite = () => {
        if (document.visibilityState === 'visible') demander();
    };
    document.addEventListener('visibilitychange', surVisibilite);
    demander();

    return () => {
        actif = false;
        document.removeEventListener('visibilitychange', surVisibilite);
        verrou?.release().catch(() => {});
        verrou = null;
    };
}

let audioCourant = null;

function voixNavigateur(texte) {
    return new Promise((resolve) => {
        if (!('speechSynthesis' in window)) {
            resolve();
            return;
        }
        const enonce = new SpeechSynthesisUtterance(texte);
        enonce.lang = 'fr-FR';
        enonce.rate = 1.02;
        const voix = window.speechSynthesis.getVoices().filter((v) => v.lang.startsWith('fr'));
        enonce.voice = voix.find((v) => /female|femme|amelie|audrey|marie|julie|denise/i.test(v.name)) || voix[0] || null;
        enonce.onend = resolve;
        enonce.onerror = resolve;
        window.speechSynthesis.speak(enonce);
    });
}

/**
 * Lit un texte à voix haute.
 */
export async function parler(texte, urlVoix) {
    arreterParole();
    if (urlVoix) {
        try {
            const reponse = await fetch(urlVoix, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'audio/mpeg',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ texte }),
            });
            if (reponse.ok && reponse.headers.get('content-type')?.startsWith('audio')) {
                const url = URL.createObjectURL(await reponse.blob());
                audioCourant = new Audio(url);
                await new Promise((resolve) => {
                    audioCourant.onended = resolve;
                    audioCourant.onerror = resolve;
                    audioCourant.play().catch(resolve);
                });
                URL.revokeObjectURL(url);
                return;
            }
        } catch {
            // Repli sur la voix du navigateur.
        }
    }
    await voixNavigateur(texte);
}

export function arreterParole() {
    if (audioCourant) {
        audioCourant.pause();
        audioCourant = null;
    }
    if ('speechSynthesis' in window) window.speechSynthesis.cancel();
}
