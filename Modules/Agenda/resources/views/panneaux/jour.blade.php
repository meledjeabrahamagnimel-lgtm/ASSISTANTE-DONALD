<section class="carte apparait">
    <div class="flex items-center justify-between gap-3 p-5 border-b border-trait">
        <div><p class="micro">Agenda du jour</p><h2 class="text-xl mt-1">{{ $evenements->count() }} rendez-vous</h2></div>
        <a href="{{ route('agenda.index') }}" class="btn btn-blanc btn-sm btn-icone" aria-label="Ouvrir l'agenda"><x-core::icone nom="agenda" taille="16" /></a>
    </div>
    @forelse($evenements as $evenement)
        @include('agenda::partials.evenement')
    @empty
        <x-core::vide icone="agenda" texte="Aucun rendez-vous aujourd'hui." />
    @endforelse
</section>
