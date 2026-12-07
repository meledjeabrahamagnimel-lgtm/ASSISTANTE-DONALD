import Alpine from 'alpinejs';
import { EcouteContinue, reconnaissanceDisponible } from './voix';
import donaldeDiscussion from './discussion';
import { reunionDirecte, reunionAttente } from './reunion';
import { travailSuivi } from './travail';

window.Alpine = Alpine;
Alpine.data('donaldeDiscussion', donaldeDiscussion);
Alpine.data('reunionDirecte', reunionDirecte);
Alpine.data('reunionAttente', reunionAttente);
Alpine.data('travailSuivi', travailSuivi);
Alpine.start();

// Confirmation avant suppression et envoi automatique des filtres (sans gestionnaire en ligne : compatible CSP).
document.addEventListener('submit', (evenement) => {
    const message = evenement.target.dataset?.confirmer;
    if (message && !window.confirm(message)) {
        evenement.preventDefault();
    }
});
document.addEventListener('change', (evenement) => {
    if (evenement.target.matches('[data-soumission-auto]')) {
        evenement.target.form?.requestSubmit();
    }
});

// Fermeture automatique des messages flash.
document.querySelectorAll('[data-auto-close]').forEach((toast) => {
    setTimeout(() => toast.remove(), 5000);
});

// Bouton « Dicter » des champs de saisie libre : le texte s'écrit en direct dans
// le champ, le micro reste ouvert jusqu'au second clic, et rien n'est envoyé
// sans que l'utilisateur valide le formulaire lui-même.
document.querySelectorAll('[data-dictee]').forEach((bouton) => {
    if (!reconnaissanceDisponible()) {
        bouton.hidden = true;
        return;
    }
    let ecoute = null;
    bouton.addEventListener('click', () => {
        if (ecoute) {
            ecoute.arreter();
            return;
        }
        const champ = bouton.closest('form').querySelector('input[name="message"], textarea[name="message"]');
        let avant = null;
        const joindre = (debut, suite) => [debut, suite].filter((t) => t && t.trim()).join(' ');
        ecoute = new EcouteContinue({
            surFinal: (texte) => {
                champ.value = joindre(avant ?? champ.value, texte);
                avant = null;
            },
            surProvisoire: (provisoire) => {
                if (avant === null) avant = champ.value;
                champ.value = provisoire ? joindre(avant, provisoire) : avant;
                if (!provisoire) avant = null;
            },
            surEtat: (etat) => {
                if (etat === 'arret' || etat === 'erreur') {
                    bouton.classList.remove('btn-or');
                    ecoute = null;
                    champ.focus();
                }
            },
        });
        bouton.classList.add('btn-or');
        ecoute.demarrer();
    });
});

// Application installable (PWA).
if ('serviceWorker' in navigator && window.isSecureContext) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}
