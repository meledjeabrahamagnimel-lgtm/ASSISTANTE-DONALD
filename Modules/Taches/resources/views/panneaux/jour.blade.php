<section class="carte apparait">
    <div class="flex items-center justify-between gap-3 p-5 border-b border-trait">
        <div>
            <p class="micro">À faire aujourd'hui</p>
            <h2 class="text-xl mt-1">{{ $taches->count() }} tâche{{ $taches->count() > 1 ? 's' : '' }} @if($enRetard)<span class="badge b-alerte align-middle ml-1">{{ $enRetard }} en retard</span>@endif</h2>
        </div>
        <a href="{{ route('taches.index', ['vue' => 'jour']) }}" class="btn btn-blanc btn-sm">Tout voir <x-core::icone nom="fleche" taille="15" /></a>
    </div>
    @forelse($taches as $tache)
        @include('taches::partials.ligne')
    @empty
        <x-core::vide icone="check" texte="Rien d'urgent aujourd'hui. Profitez-en pour avancer un projet." />
    @endforelse
</section>
