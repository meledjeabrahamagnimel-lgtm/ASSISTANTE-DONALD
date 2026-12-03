@php($faite = $tache->statut === \Modules\Taches\Enums\StatutTache::Faite)
<div class="ligne {{ $faite ? 'opacity-60' : '' }}">
    <form method="POST" action="{{ route('taches.basculer', $tache) }}">
        @csrf
        <button class="coche {{ $faite ? 'faite' : '' }}" aria-label="{{ $faite ? 'Rouvrir' : 'Marquer comme faite' }}">@if($faite)<x-core::icone nom="check" taille="16" />@endif</button>
    </form>
    <div class="flex-1 min-w-0">
        <p class="font-semibold leading-snug {{ $faite ? 'line-through' : '' }}">{{ $tache->titre }}</p>
        <div class="flex flex-wrap items-center gap-2 mt-1 text-xs muted">
            <x-core::pole :pole="$tache->pole" />
            <span class="inline-flex items-center gap-1"><span class="feu {{ $tache->priorite->feu() }}"></span>{{ $tache->priorite->libelle() }}</span>
            @if($tache->echeance_at)
                <span class="inline-flex items-center gap-1 {{ $tache->estEnRetard() ? 'text-alerte font-bold' : '' }}"><x-core::icone nom="horloge" taille="13" />{{ $tache->echeance_at->isToday() ? $tache->echeance_at->format('H\hi') : $tache->echeance_at->translatedFormat('D j M H\hi') }}</span>
            @endif
            @if($tache->reports > 1)<span class="badge b-attention">Reportée {{ $tache->reports }}×</span>@endif
            @if($tache->interlocuteur)<span>· {{ $tache->interlocuteur }}</span>@endif
        </div>
    </div>
    @unless($faite)
        <form method="POST" action="{{ route('taches.reporter', $tache) }}" class="hidden sm:block">
            @csrf
            <button class="btn btn-texte btn-sm" title="Reporter à demain"><x-core::icone nom="report" taille="15" /> Demain</button>
        </form>
    @endunless
    <a href="{{ route('taches.edit', $tache) }}" class="btn btn-texte btn-sm btn-icone" aria-label="Modifier"><x-core::icone nom="crayon" taille="15" /></a>
</div>
