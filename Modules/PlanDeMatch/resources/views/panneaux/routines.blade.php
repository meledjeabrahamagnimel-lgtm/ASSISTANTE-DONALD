<section class="carte apparait">
    <div class="flex items-center justify-between gap-3 p-5 border-b border-trait">
        <div><p class="micro">Ne pas briser la chaîne</p><h2 class="text-xl mt-1">Habitudes du jour</h2></div>
        <a href="{{ route('plan.index') }}" class="btn btn-blanc btn-sm">Plan de match <x-core::icone nom="fleche" taille="15" /></a>
    </div>
    @forelse($routines as $routine)
        @include('plandematch::partials.routine')
    @empty
        <x-core::vide icone="flamme" texte="Aucune habitude prévue aujourd'hui. Choisissez une habitude ancre par domaine." />
    @endforelse
</section>
