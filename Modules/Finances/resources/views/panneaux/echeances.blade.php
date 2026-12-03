<section class="carte apparait">
    <div class="flex items-center justify-between gap-3 p-5 border-b border-trait">
        <div><p class="micro">Échéances à venir</p><h2 class="text-xl mt-1">Paiements</h2></div>
        <a href="{{ route('finances.paiements.index') }}" class="btn btn-blanc btn-sm btn-icone" aria-label="Paiements récurrents"><x-core::icone nom="finances" taille="16" /></a>
    </div>
    @forelse($paiements as $paiement)
        @php($jours = $paiement->joursRestants())
        <div class="ligne">
            <span class="feu {{ $jours < 0 ? 'feu-rouge' : ($jours <= $paiement->rappel_jours_avant ? 'feu-orange' : 'feu-vert') }}"></span>
            <span class="flex-1 min-w-0"><b class="block truncate">{{ $paiement->libelle }}</b><span class="aide">{{ $jours < 0 ? 'En retard' : ($jours === 0 ? "Aujourd'hui" : 'Dans '.$jours.' j') }}</span></span>
            <span class="chiffre text-sm">@fcfa($paiement->montant)</span>
        </div>
    @empty
        <x-core::vide icone="finances" texte="Aucune échéance dans les 10 jours." />
    @endforelse
</section>
