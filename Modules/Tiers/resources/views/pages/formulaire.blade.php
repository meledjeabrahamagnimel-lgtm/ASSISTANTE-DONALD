@php($nouveau = ! $tiers->exists)
<x-core::layouts.app :titre="$nouveau ? 'Nouvelle fiche' : $tiers->raison_sociale">
    <x-core::titre surtitre="{{ $nouveau ? 'Nouvelle fiche' : 'Modifier' }}" :titre="$nouveau ? 'Ajouter un '.mb_strtolower($tiers->type->libelle()) : $tiers->nomAffiche()" />
    <form method="POST" action="{{ $nouveau ? route('tiers.store') : route('tiers.update', $tiers) }}" class="flex flex-col gap-6">
        @csrf @unless($nouveau) @method('PUT') @endunless
        <section class="carte p-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <p class="micro sm:col-span-2 lg:col-span-3">Identité</p>
            <x-core::champ nom="type" libelle="Type" :options="\Modules\Tiers\Enums\TypeTiers::options()" :valeur="$tiers->type->value" requis />
            <x-core::champ nom="raison_sociale" libelle="Raison sociale" :valeur="$tiers->raison_sociale" requis />
            <x-core::champ nom="sigle" libelle="Sigle" :valeur="$tiers->sigle" />
            <x-core::champ nom="forme_juridique" libelle="Forme juridique" :valeur="$tiers->forme_juridique" placeholder="SARL, SA, SAS…" />
            <x-core::champ nom="rccm" libelle="RCCM" :valeur="$tiers->rccm" />
            <x-core::champ nom="ncc" libelle="N° compte contribuable" :valeur="$tiers->ncc" />
            <x-core::champ nom="regime_fiscal" libelle="Régime fiscal" :options="['' => '—'] + \Modules\Tiers\Models\Tiers::REGIMES" :valeur="$tiers->regime_fiscal" />
            <x-core::champ nom="mois_cloture" libelle="Clôture de l'exercice" :options="['' => '—'] + collect(range(1, 12))->mapWithKeys(fn ($m) => [$m => 'Fin '.\Illuminate\Support\Carbon::create(2000, $m)->translatedFormat('F')])->all()" :valeur="$tiers->mois_cloture" />
            <x-core::champ nom="secteur" libelle="Secteur d'activité" :valeur="$tiers->secteur" />
            <x-core::champ nom="delai_paiement" libelle="Délai de paiement (jours)" type="number" :valeur="$tiers->delai_paiement" min="0" max="365" />
            <x-core::champ nom="site_web" libelle="Site web" type="url" :valeur="$tiers->site_web" />
        </section>
        <section class="carte p-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <p class="micro sm:col-span-2 lg:col-span-3">Contact</p>
            <x-core::champ nom="contact_nom" libelle="Interlocuteur" :valeur="$tiers->contact_nom" />
            <x-core::champ nom="contact_fonction" libelle="Fonction" :valeur="$tiers->contact_fonction" />
            <x-core::champ nom="email" libelle="E-mail" type="email" :valeur="$tiers->email" />
            <x-core::champ nom="telephone" libelle="Téléphone" type="tel" :valeur="$tiers->telephone" />
            <x-core::champ nom="whatsapp" libelle="WhatsApp" type="tel" :valeur="$tiers->whatsapp" />
            <x-core::champ nom="adresse" libelle="Adresse" :valeur="$tiers->adresse" />
            <x-core::champ nom="ville" libelle="Ville" :valeur="$tiers->ville" />
            <x-core::champ nom="pays" libelle="Pays" :valeur="$tiers->pays" />
            @unless($nouveau)
                <label class="flex items-center gap-2 text-sm self-end pb-3"><input type="checkbox" name="actif" value="1" class="accent-black w-4 h-4" @checked(old('actif', $tiers->actif))> Fiche active</label>
            @endunless
            <div class="sm:col-span-2 lg:col-span-3"><x-core::champ nom="notes" libelle="Notes" type="textarea" :valeur="$tiers->notes" rows="3" /></div>
        </section>
        <div class="flex justify-between gap-3">
            <a href="{{ $nouveau ? route('tiers.clients') : route('tiers.show', $tiers) }}" class="btn btn-texte"><x-core::icone nom="retour" /> Annuler</a>
            <button class="btn btn-noir"><x-core::icone nom="check" /> Enregistrer</button>
        </div>
    </form>
</x-core::layouts.app>
