/**
 * Navigation sans rechargement : les liens et formulaires internes sont
 * chargés en arrière-plan, puis seules les zones de la page qui changent
 * (contenu, menu actif, titre, messages) sont remplacées. Ce qui vit en
 * dehors de ces zones continue de tourner : l'enregistrement d'une réunion
 * ne s'arrête plus quand on change de page.
 *
 * Repli sur une navigation classique pour : liens externes, nouvel onglet,
 * téléchargements, réponses qui ne sont pas des pages, déconnexion, éléments
 * marqués data-navigation="complete", et toute erreur.
 */

/** Zones remplacées à chaque navigation (attribut data-zone). */
const ZONES = ['main', 'laterale', 'titre', 'actions-haut', 'onglets', 'menu-mobile', 'toasts'];

/** Fichiers téléchargés : jamais chargés en arrière-plan. */
const EXTENSIONS_FICHIERS = /\.(pdf|csv|xlsx?|docx?|pptx?|zip|txt|json|xml|png|jpe?g|gif|webp|svg|mp3|mp4|webm|ogg|wav|ics)$/i;

let controleur = null;
let barre = null;

const activee = () => Boolean(document.querySelector('[data-zone="main"]'));

function progression(etat) {
    if (!barre) {
        barre = document.createElement('div');
        barre.className = 'barre-navigation';
        barre.setAttribute('aria-hidden', 'true');
        document.body.append(barre);
    }
    if (etat === 'debut') {
        barre.style.opacity = '1';
        barre.style.width = '0';
        requestAnimationFrame(() => (barre.style.width = '70%'));
    } else {
        barre.style.width = '100%';
        setTimeout(() => {
            barre.style.opacity = '0';
            barre.style.width = '0';
        }, 250);
    }
}

function memeOrigine(url) {
    return url.origin === window.location.origin && (url.protocol === 'http:' || url.protocol === 'https:');
}

function lienNavigable(lien, evenement) {
    if (evenement.defaultPrevented || evenement.button !== 0 || evenement.metaKey || evenement.ctrlKey || evenement.shiftKey || evenement.altKey) return false;
    if (!lien.href || lien.hasAttribute('download') || lien.closest('[data-navigation="complete"]')) return false;
    if (lien.target && lien.target !== '_self') return false;
    const url = new URL(lien.href, window.location.href);
    if (!memeOrigine(url) || EXTENSIONS_FICHIERS.test(url.pathname)) return false;
    // Simple ancre dans la même page : le navigateur s'en charge.
    if (url.hash && url.pathname === window.location.pathname && url.search === window.location.search) return false;
    return true;
}

/** Ferme le menu mobile (état Alpine de la mise en page). */
function fermerMenu() {
    const racine = document.querySelector('[data-zone="main"]')?.closest('[x-data]');
    if (racine && window.Alpine) {
        try {
            const donnees = window.Alpine.$data(racine);
            if (donnees && 'menu' in donnees) donnees.menu = false;
        } catch {
            // Pas d'état Alpine : rien à fermer.
        }
    }
}

export function fermetureAutomatique(racine = document) {
    racine.querySelectorAll('[data-auto-close]').forEach((toast) => {
        setTimeout(() => toast.remove(), 5000);
    });
}

function telecharger(blob, reponse) {
    const disposition = reponse.headers.get('content-disposition') || '';
    const nom = decodeURIComponent((disposition.match(/filename\*=UTF-8''([^;]+)/i) || disposition.match(/filename="?([^";]+)"?/i) || [])[1] || 'fichier');
    const url = URL.createObjectURL(blob);
    const lien = document.createElement('a');
    lien.href = url;
    lien.download = nom;
    document.body.append(lien);
    lien.click();
    lien.remove();
    setTimeout(() => URL.revokeObjectURL(url), 10000);
}

/** Affiche une page complète reçue en réponse à un formulaire, sans zones connues. */
function remplacerDocument(html) {
    document.open();
    document.write(html);
    document.close();
}

function remplacerZones(nouveau) {
    ZONES.forEach((zone) => {
        const ancienne = document.querySelector(`[data-zone="${zone}"]`);
        const suivante = nouveau.querySelector(`[data-zone="${zone}"]`);
        if (ancienne && suivante) {
            ancienne.replaceWith(document.importNode(suivante, true));
        }
    });
    document.title = nouveau.title;
    const jeton = nouveau.querySelector('meta[name="csrf-token"]')?.content;
    if (jeton) document.querySelector('meta[name="csrf-token"]')?.setAttribute('content', jeton);
    fermetureAutomatique(document.querySelector('[data-zone="toasts"]') ?? document);
}

/**
 * Charge une adresse et remplace les zones de la page.
 *
 * @param {string} adresse
 * @param {{ methode?: string, corps?: FormData|null, historique?: 'ajouter'|'remplacer'|'aucun', defilement?: number }} options
 */
export async function naviguer(adresse, { methode = 'GET', corps = null, historique = 'ajouter', defilement = 0 } = {}) {
    controleur?.abort();
    controleur = new AbortController();
    const signal = controleur.signal;
    progression('debut');

    let reponse;
    try {
        reponse = await fetch(adresse, {
            method: methode,
            body: corps,
            credentials: 'same-origin',
            redirect: 'follow',
            headers: { Accept: 'text/html,application/xhtml+xml', 'X-Navigation': 'donald' },
            signal,
        });
    } catch (erreur) {
        if (erreur.name === 'AbortError') return;
        progression('fin');
        // Réseau coupé : on laisse le navigateur afficher la page (ou son erreur).
        if (methode === 'GET') window.location.assign(adresse);
        return;
    }

    const type = reponse.headers.get('content-type') || '';
    const final = new URL(reponse.url || adresse, window.location.href);

    // Jeton CSRF expiré (page restée ouverte longtemps) : rechargement complet.
    if (reponse.status === 419) {
        window.location.reload();
        return;
    }

    if (!type.includes('text/html')) {
        progression('fin');
        if (methode === 'GET') {
            window.location.assign(final.href);
        } else {
            telecharger(await reponse.blob(), reponse);
        }
        return;
    }

    const html = await reponse.text();
    if (signal.aborted) return;
    const nouveau = new DOMParser().parseFromString(html, 'text/html');

    if (!nouveau.querySelector('[data-zone="main"]') || !memeOrigine(final)) {
        // Autre mise en page (connexion, erreur, console) : affichage complet.
        progression('fin');
        if (methode === 'GET' || reponse.redirected) {
            window.location.assign(final.href);
        } else {
            remplacerDocument(html);
        }
        return;
    }

    if (historique === 'ajouter') {
        window.history.replaceState({ ...(window.history.state || {}), navigation: true, defilement: window.scrollY }, '');
        window.history.pushState({ navigation: true }, '', final.href);
    } else if (historique === 'remplacer') {
        window.history.replaceState({ navigation: true }, '', final.href);
    }

    remplacerZones(nouveau);
    fermerMenu();
    progression('fin');

    if (final.hash && document.getElementById(final.hash.slice(1))) {
        document.getElementById(final.hash.slice(1)).scrollIntoView();
    } else {
        window.scrollTo(0, defilement);
    }
    document.querySelector('[data-zone="main"]')?.focus({ preventScroll: true });
    document.dispatchEvent(new CustomEvent('donald:navigation', { detail: { url: final.href } }));
}

function surClic(evenement) {
    const lien = evenement.target.closest?.('a[href]');
    if (!lien || !activee() || !lienNavigable(lien, evenement)) return;
    evenement.preventDefault();
    naviguer(lien.href);
}

function surEnvoi(evenement) {
    const formulaire = evenement.target;
    if (evenement.defaultPrevented || !(formulaire instanceof HTMLFormElement) || !activee()) return;
    const bouton = evenement.submitter;
    if (formulaire.closest('[data-navigation="complete"]') || bouton?.closest('[data-navigation="complete"]')) return;
    const cible = bouton?.getAttribute('formtarget') || formulaire.getAttribute('target');
    if (cible && cible !== '_self') return;

    const action = new URL(bouton?.getAttribute('formaction') || formulaire.getAttribute('action') || window.location.href, window.location.href);
    const methode = (bouton?.getAttribute('formmethod') || formulaire.getAttribute('method') || 'GET').toUpperCase();
    if (!memeOrigine(action) || methode === 'DIALOG') return;

    evenement.preventDefault();
    let donnees;
    try {
        donnees = new FormData(formulaire, bouton ?? undefined);
    } catch {
        donnees = new FormData(formulaire);
    }

    // Pas de double envoi pendant le chargement.
    formulaire.setAttribute('aria-busy', 'true');
    if (bouton) bouton.disabled = true;
    const liberer = () => {
        formulaire.removeAttribute('aria-busy');
        if (bouton) bouton.disabled = false;
    };

    if (methode === 'GET') {
        const parametres = new URLSearchParams();
        donnees.forEach((valeur, nom) => typeof valeur === 'string' && parametres.append(nom, valeur));
        action.search = parametres.toString();
        naviguer(action.href).finally(liberer);
    } else {
        naviguer(action.href, { methode: 'POST', corps: donnees }).finally(liberer);
    }
}

function surRetour(evenement) {
    if (!evenement.state?.navigation || !activee()) return;
    naviguer(window.location.href, { historique: 'aucun', defilement: evenement.state.defilement ?? 0 });
}

export function demarrerNavigation() {
    if (!activee() || !window.fetch || !window.DOMParser) return;
    window.history.replaceState({ ...(window.history.state || {}), navigation: true }, '');
    document.addEventListener('click', surClic);
    document.addEventListener('submit', surEnvoi);
    window.addEventListener('popstate', surRetour);
}
