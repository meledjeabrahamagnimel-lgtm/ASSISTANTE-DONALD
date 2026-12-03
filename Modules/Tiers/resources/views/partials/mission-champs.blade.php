@php($m = $mission ?? new \Modules\Tiers\Models\Mission(['exercice' => now()->year]))
<x-core::champ nom="type" libelle="Métier" :options="\Modules\Tiers\Enums\TypeMission::options()" :valeur="$m->type?->value" requis />
<x-core::champ nom="intitule" libelle="Intitulé" :valeur="$m->intitule" placeholder="ex. Tenue comptable 2026" />
<x-core::champ nom="statut" libelle="Statut" :options="\Modules\Tiers\Enums\StatutMission::options()" :valeur="$m->statut?->value" requis />
<x-core::champ nom="exercice" libelle="Exercice" type="number" :valeur="$m->exercice" min="2000" max="2100" />
<x-core::champ nom="periodicite" libelle="Périodicité" :options="\Modules\Tiers\Enums\Periodicite::options()" :valeur="$m->periodicite?->value" requis />
<x-core::champ nom="honoraires" libelle="Honoraires par période (FCFA)" type="number" :valeur="$m->honoraires" min="0" />
<x-core::champ nom="prochaine_echeance" libelle="Prochaine échéance" type="date" :valeur="$m->prochaine_echeance?->toDateString()" />
<x-core::champ nom="echeance_libelle" libelle="Objet de l'échéance" :valeur="$m->echeance_libelle" placeholder="Déclaration TVA, DSF, rapport…" />
<x-core::champ nom="responsable_id" libelle="Responsable au cabinet" :options="$responsables" :valeur="$m->responsable_id" />
<x-core::champ nom="debut" libelle="Début" type="date" :valeur="$m->debut?->toDateString()" />
<x-core::champ nom="fin" libelle="Fin" type="date" :valeur="$m->fin?->toDateString()" />
<div class="sm:col-span-2 lg:col-span-3"><x-core::champ nom="notes" libelle="Notes" type="textarea" :valeur="$m->notes" rows="2" /></div>
