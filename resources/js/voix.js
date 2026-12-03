/**
 * Voix de Donalde : reconnaissance (je parle, elle transcrit) et synthèse
 * (elle répond à voix haute). La synthèse passe d'abord par le serveur
 * (voix clonée, ElevenLabs) puis retombe sur la voix française du navigateur.
 */
const Reconnaissance = window.SpeechRecognition || window.webkitSpeechRecognition;

export function reconnaissanceDisponible() {
    return Boolean(Reconnaissance);
}

/**
 * Écoute une phrase en français et renvoie le texte transcrit.
 *
 * @returns {Promise<string>}
 */
export function ecouter({ langue = 'fr-FR', surIntermediaire = null } = {}) {
    return new Promise((resolve, reject) => {
        if (!Reconnaissance) {
            reject(new Error('Reconnaissance vocale indisponible sur ce navigateur.'));
            return;
        }
        const reco = new Reconnaissance();
        reco.lang = langue;
        reco.interimResults = Boolean(surIntermediaire);
        reco.maxAlternatives = 1;
        let final = '';
        reco.onresult = (evenement) => {
            let provisoire = '';
            for (const resultat of evenement.results) {
                if (resultat.isFinal) {
                    final = resultat[0].transcript;
                } else {
                    provisoire += resultat[0].transcript;
                }
            }
            if (surIntermediaire) surIntermediaire(final || provisoire);
        };
        reco.onerror = (evenement) => (evenement.error === 'no-speech' ? resolve('') : reject(evenement.error));
        reco.onend = () => resolve(final.trim());
        reco.start();
        ecouter.arreter = () => reco.stop();
    });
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
