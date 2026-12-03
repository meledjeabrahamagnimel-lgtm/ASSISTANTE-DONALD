<div class="flex flex-col gap-4">
    @forelse($rapport->rubriques as $rubrique)
        <section class="carte {{ $rubrique['alerte'] ? 'border-alerte/40' : '' }}">
            <div class="flex items-center gap-2 p-4 border-b border-trait">
                <span class="feu {{ $rubrique['alerte'] ? 'feu-rouge' : 'feu-vert' }}"></span>
                <h2 class="text-base">{{ $rubrique['titre'] }}</h2>
            </div>
            <ul class="p-4 flex flex-col gap-2 text-sm">
                @foreach($rubrique['lignes'] as $ligne)
                    <li class="flex gap-2"><span class="text-or-fonce font-bold">›</span><span>{{ $ligne }}</span></li>
                @endforeach
            </ul>
        </section>
    @empty
        <div class="carte"><x-core::vide icone="soleil" texte="Rien à signaler pour ce rituel." /></div>
    @endforelse
</div>
