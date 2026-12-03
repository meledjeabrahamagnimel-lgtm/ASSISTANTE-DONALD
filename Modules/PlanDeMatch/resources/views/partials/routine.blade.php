@php($faite = $routine->estFaiteLe(today()))
@php($chaine = $chaines[$routine->id] ?? $routine->chaine())
<div class="ligne">
    <form method="POST" action="{{ route('plan.routines.pointer', $routine) }}">
        @csrf
        <button class="coche {{ $faite ? 'faite' : '' }}" aria-label="{{ $faite ? 'Retirer le pointage' : 'Fait aujourd\'hui' }}" @disabled(! $routine->estPrevueLe(today()))>@if($faite)<x-core::icone nom="check" taille="16" />@endif</button>
    </form>
    <div class="flex-1 min-w-0">
        <p class="font-semibold leading-snug">{{ $routine->intitule }}</p>
        <div class="flex flex-wrap items-center gap-2 mt-1 text-xs muted">
            <x-core::pole :pole="$routine->pole" />
            @if($routine->creneau())<span>{{ $routine->creneau() }}</span>@endif
            <span class="badge {{ $routine->etat === 'ancree' ? 'b-ok' : ($routine->etat === 'en_test' ? 'b-or' : '') }}">{{ \Modules\PlanDeMatch\Models\Routine::ETATS[$routine->etat] }}</span>
            @if($routine->aManqueHier())<span class="badge b-alerte">Manquée hier : pas deux fois de suite</span>@endif
        </div>
    </div>
    <span class="inline-flex items-center gap-1 chiffre {{ $chaine > 0 ? 'text-black' : 'muted' }}" title="Jours consécutifs"><x-core::icone nom="flamme" taille="16" class="{{ $chaine > 0 ? 'text-or-fonce' : '' }}" />{{ $chaine }}</span>
</div>
