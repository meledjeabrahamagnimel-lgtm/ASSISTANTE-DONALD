{{-- Une mission : métier, titre, échéance, actions. Deux rangées sur mobile, une seule à partir de md. --}}
@php($enCours = $mission->statut === \Modules\Tiers\Enums\StatutMission::EnCours)
<div class="ligne text-sm !flex-col !items-stretch md:!flex-row md:!items-center gap-3 {{ $mission->statut === \Modules\Tiers\Enums\StatutMission::Terminee ? 'opacity-60' : '' }}">
    <div class="flex items-start md:items-center gap-3 flex-1 min-w-0">
        <span class="badge {{ $enCours ? 'b-or' : 'b-contour' }} shrink-0 md:w-36 justify-center">{{ $mission->type->libelle() }}</span>
        <span class="min-w-0 flex-1">
            <b class="block truncate">{{ ($avecClient ?? false) ? $mission->tiers->nomAffiche() : $mission->titre() }}</b>
            <span class="aide block">
                @if($avecClient ?? false){{ $mission->titre() }} · @endif{{ $mission->statut->libelle() }} · {{ $mission->periodicite->libelle() }}@if($mission->honoraires) · <span class="whitespace-nowrap">@fcfa($mission->honoraires)</span>@endif @if($mission->responsable) · {{ $mission->responsable->name }}@endif
            </span>
        </span>
    </div>
    <div class="flex items-center gap-2 justify-between md:justify-end md:shrink-0">
        @if($mission->prochaine_echeance)
            <span class="flex items-center gap-1.5 text-xs md:text-right md:max-w-[240px] {{ $mission->enRetard() ? 'text-alerte font-bold' : 'muted' }}">
                <x-core::icone nom="horloge" taille="14" class="shrink-0" />
                <span>{{ $mission->echeance_libelle ? $mission->echeance_libelle.' · ' : '' }}{{ $mission->prochaine_echeance->format('d/m/Y') }}@if($mission->enRetard()) · en retard @endif</span>
            </span>
        @else
            <span class="text-xs muted">Pas d'échéance</span>
        @endif
        <span class="flex items-center gap-1 shrink-0">
            @if($mission->prochaine_echeance && $enCours)
                <form method="POST" action="{{ route('tiers.missions.echeance', $mission) }}">@csrf<button class="btn btn-blanc btn-sm" title="Marquer l'échéance comme traitée"><x-core::icone nom="check" taille="14" /> Traitée</button></form>
            @endif
            <a href="{{ route('tiers.missions.edit', $mission) }}" class="btn btn-texte btn-sm btn-icone" aria-label="Modifier la mission"><x-core::icone nom="crayon" taille="14" /></a>
        </span>
    </div>
</div>
