import { ecouter, parler, arreterParole, reconnaissanceDisponible } from './voix';

/**
 * Composant Alpine de l'écran « Discussion avec Donalde ».
 * Texte et voix, avec un mode conversation mains libres.
 */
export default ({ urlEnvoyer, urlVoix, conversation = null, messages = [] }) => ({
    messages,
    conversation,
    saisie: '',
    envoiEnCours: false,
    ecoute: false,
    mainsLibres: false,
    voixActive: true,
    transcription: '',
    micro: reconnaissanceDisponible(),

    init() {
        this.$nextTick(() => this.defiler());
    },

    defiler() {
        const zone = this.$refs.fil;
        if (zone) zone.scrollTop = zone.scrollHeight;
    },

    async envoyer(texte = null) {
        const message = (texte ?? this.saisie).trim();
        if (!message || this.envoiEnCours) return;
        this.saisie = '';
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
            if (this.voixActive) await parler(donnees.reponse, urlVoix);
        } catch (erreur) {
            this.messages.push({ role: 'assistant', contenu: "Je n'ai pas pu traiter la demande : " + erreur.message, erreur: true });
        } finally {
            this.envoiEnCours = false;
            this.$nextTick(() => this.defiler());
        }

        if (this.mainsLibres) this.dicter();
    },

    async dicter() {
        if (!this.micro || this.ecoute) return;
        arreterParole();
        this.ecoute = true;
        this.transcription = '';
        try {
            const texte = await ecouter({ surIntermediaire: (t) => (this.transcription = t) });
            this.ecoute = false;
            if (texte) {
                await this.envoyer(texte);
            } else if (this.mainsLibres) {
                this.mainsLibres = false;
            }
        } catch {
            this.ecoute = false;
            this.mainsLibres = false;
        }
    },

    basculerMainsLibres() {
        this.mainsLibres = !this.mainsLibres;
        if (this.mainsLibres) {
            this.voixActive = true;
            this.dicter();
        } else {
            ecouter.arreter?.();
            arreterParole();
        }
    },

    relire(texte) {
        parler(texte, urlVoix);
    },
});
