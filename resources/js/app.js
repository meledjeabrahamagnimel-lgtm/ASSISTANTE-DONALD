import Alpine from 'alpinejs';
import { ecouter, reconnaissanceDisponible } from './voix';
import donaldeDiscussion from './discussion';

window.Alpine = Alpine;
Alpine.data('donaldeDiscussion', donaldeDiscussion);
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

// Bouton « Dicter » des champs de saisie libre.
document.querySelectorAll('[data-dictee]').forEach((bouton) => {
    if (!reconnaissanceDisponible()) {
        bouton.hidden = true;
        return;
    }
    bouton.addEventListener('click', async () => {
        const formulaire = bouton.closest('form');
        const champ = formulaire.querySelector('input[name="message"], textarea[name="message"]');
        bouton.classList.add('btn-or');
        try {
            const texte = await ecouter();
            if (texte) {
                champ.value = texte;
                formulaire.requestSubmit();
            }
        } catch (erreur) {
            console.warn('Dictée interrompue', erreur);
        } finally {
            bouton.classList.remove('btn-or');
        }
    });
});

// Application installable (PWA).
if ('serviceWorker' in navigator && window.isSecureContext) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}
