{{-- Une mission : métier, échéance, honoraires, actions rapides. --}}
<div class="ligne text-sm flex-wrap md:flex-nowrap {{ $mission->statut === \Modules\Tiers\Enums\StatutMission::Terminee ? 'opacity-60' : '' }}">
    <span class="badge {{ $mission->statut === \Modules\Tiers\Enums\StatutMission::EnCours ? 'b-or' : 'b-contour' }} w-32 justify-center">{{ $mission->type->libelle() }}</span>
    <span class="flex-1 min-w-[160px]">
        <b>{{ $avecClient ?? false ? $mission->tiers->nomAffiche() : $mission->titre() }}</b>
        <span class="aide block">
            @if($avecClient ?? false){{ $mission->titre() }} · @endif{{ $mission->statut->libelle() }} · {{ $mission->periodicite->libelle() }}@if($mission->honoraires) · <span class="whitespace-nowrap">@fcfa($mission->honoraires)</span>@endif @if($mission->responsable) · {{ $mission->responsable->name }}@endif
        </span>
    </span>
    <span class="flex items-center gap-2 shrink-0 ml-auto">
    @if($mission->prochaine_echeance)
        <span class="text-xs text-right max-w-[220px] {{ $mission->enRetard() ? 'text-alerte font-bold' : 'muted' }}">
            <x-core::icone nom="horloge" taille="12" /> {{ $mission->echeance_libelle ? $mission->echeance_libelle.' · ' : '' }}{{ $mission->prochaine_echeance->format('d/m/Y') }}@if($mission->enRetard()) · en retard @endif
        </span>
        @if($mission->statut === \Modules\Tiers\Enums\StatutMission::EnCours)
            <form method="POST" action="{{ route('tiers.missions.echeance', $mission) }}">@csrf<button class="btn btn-blanc btn-sm" title="Marquer l'échéance comme traitée"><x-core::icone nom="check" taille="14" /> Traitée</button></form>
        @endif
    @endif
    <a href="{{ route('tiers.missions.edit', $mission) }}" class="btn btn-texte btn-sm" aria-label="Modifier la mission"><x-core::icone nom="crayon" taille="14" /></a>
    </span>
</div>
