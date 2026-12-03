@props(['titre' => null])
@php
    $nonLues = auth()->user()?->unreadNotifications()->count() ?? 0;
@endphp
<x-core::layouts.base :titre="$titre">
<div class="min-h-screen flex flex-col pb-24 md:pb-0" x-data="{ menu: false }">
    <header class="sticky top-0 z-30 verre border-b border-trait" style="padding-top: env(safe-area-inset-top)">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 min-h-[68px] flex items-center gap-3">
            <a href="{{ route('core.aujourdhui') }}" class="text-black no-underline flex-none" aria-label="Accueil Donalde">
                <x-core::marque />
            </a>
            @php
                $actif = fn (array $e): bool => request()->routeIs(str($e['route'])->beforeLast('.').'*') || request()->routeIs($e['route']);
                $visibles = collect($navigation)->reject(fn (array $e): bool => in_array($e['cle'], ['reglages', 'assistant'], true));
                $principaux = $visibles->filter(fn (array $e): bool => $e['ordre'] <= 60);
                $secondaires = $visibles->diffKeys($principaux);
            @endphp
            <nav class="hidden lg:flex items-center gap-0.5 ml-auto" aria-label="Navigation principale">
                @foreach($principaux as $element)
                    <a href="{{ route($element['route']) }}" class="navbtn whitespace-nowrap {{ $actif($element) ? 'actif' : '' }}">
                        <x-core::icone :nom="$element['icone']" /> {{ $element['libelle'] }}
                    </a>
                @endforeach
                @if($secondaires->isNotEmpty())
                    <div class="relative" x-data="{ plus: false }" @click.outside="plus = false">
                        <button type="button" class="navbtn whitespace-nowrap {{ $secondaires->contains($actif) ? 'actif' : '' }}" @click="plus = !plus" :aria-expanded="plus"><x-core::icone nom="menu" /> Plus</button>
                        <div x-show="plus" x-transition x-cloak class="absolute right-0 top-full mt-2 w-56 carte p-2 flex flex-col gap-1 shadow-lg">
                            @foreach($secondaires as $element)
                                <a href="{{ route($element['route']) }}" class="navbtn {{ $actif($element) ? 'actif' : '' }}"><x-core::icone :nom="$element['icone']" /> {{ $element['libelle'] }}</a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </nav>
            <div class="flex items-center gap-1 ml-auto lg:ml-2">
                <a href="{{ route('core.notifications') }}" class="btn btn-texte btn-icone relative" aria-label="Notifications">
                    <x-core::icone nom="cloche" />
                    @if($nonLues)<span class="compteur absolute -top-0.5 -right-0.5">{{ $nonLues }}</span>@endif
                </a>
                <a href="{{ route('core.reglages') }}" class="btn btn-texte btn-icone hidden md:inline-flex" aria-label="Réglages"><x-core::icone nom="reglages" /></a>
                @if(Route::has('assistant.index'))
                    <a href="{{ route('assistant.index') }}" class="btn btn-or btn-sm hidden md:inline-flex whitespace-nowrap"><x-core::icone nom="micro" /> <span class="hidden xl:inline">Parler à</span> Donalde</a>
                @endif
                <button type="button" class="btn btn-texte btn-icone lg:hidden" @click="menu = true" aria-label="Ouvrir le menu"><x-core::icone nom="menu" /></button>
            </div>
        </div>
    </header>

    <main class="flex-1 w-full max-w-[1200px] mx-auto px-4 md:px-6 py-6 md:py-10">
        {{ $slot }}
    </main>

    <footer class="hidden md:block border-t border-trait py-6 text-center text-xs muted">
        Donalde · Secrétaire générale IA du cabinet DC-KNOWING — elle propose, vous validez.
    </footer>

    {{-- Barre d'onglets mobile --}}
    <nav class="onglets-mobiles md:hidden fixed bottom-0 inset-x-0 z-40 verre border-t border-trait grid grid-cols-5 items-end px-2" style="padding-bottom: max(8px, env(safe-area-inset-bottom))" aria-label="Navigation mobile">
        @php($mobiles = $navigationMobile)
        @foreach(array_slice($mobiles, 0, 2) as $element)
            <a href="{{ route($element['route']) }}" class="{{ request()->routeIs($element['route']) ? 'actif' : '' }}"><x-core::icone :nom="$element['icone']" taille="22" />{{ $element['libelle'] }}</a>
        @endforeach
        @if(Route::has('assistant.index'))
            <a href="{{ route('assistant.index') }}" class="-mt-6" aria-label="Parler à Donalde">
                <span class="micro-btn shadow-lg"><x-core::icone nom="micro" taille="26" /></span>
                <span class="mt-1 text-black">Donalde</span>
            </a>
        @endif
        @foreach(array_slice($mobiles, 2, 1) as $element)
            <a href="{{ route($element['route']) }}" class="{{ request()->routeIs($element['route']) ? 'actif' : '' }}"><x-core::icone :nom="$element['icone']" taille="22" />{{ $element['libelle'] }}</a>
        @endforeach
        <button type="button" class="flex flex-col items-center gap-0.5 text-[10px] font-bold text-gris py-1.5" @click="menu = true"><x-core::icone nom="menu" taille="22" />Plus</button>
    </nav>

    {{-- Menu complet (mobile / tablette) --}}
    <div x-cloak x-show="menu" x-transition.opacity class="fixed inset-0 z-50 bg-black/55 backdrop-blur-sm" @click.self="menu = false" @keydown.escape.window="menu = false">
        <div class="absolute right-0 top-0 bottom-0 w-[min(340px,88%)] bg-white p-5 flex flex-col gap-1 overflow-y-auto" x-transition>
            <div class="flex items-center justify-between mb-4">
                <x-core::marque />
                <button type="button" class="btn btn-texte btn-icone" @click="menu = false" aria-label="Fermer"><x-core::icone nom="fermer" /></button>
            </div>
            @foreach($navigation as $element)
                <a href="{{ route($element['route']) }}" class="navbtn !min-h-[48px] {{ request()->routeIs($element['route']) ? 'actif' : '' }}"><x-core::icone :nom="$element['icone']" /> {{ $element['libelle'] }}</a>
            @endforeach
            <form method="POST" action="{{ route('core.deconnexion') }}" class="mt-auto pt-4">
                @csrf
                <button class="btn btn-blanc w-full"><x-core::icone nom="sortir" /> Se déconnecter</button>
            </form>
        </div>
    </div>
</div>
</x-core::layouts.base>
