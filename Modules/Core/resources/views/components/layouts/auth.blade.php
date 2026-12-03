@props(['titre'])
<x-core::layouts.base :titre="$titre">
<main class="min-h-screen grid lg:grid-cols-2">
    <section class="flex flex-col justify-center px-6 py-12 md:px-16">
        <x-core::marque grand />
        {{ $slot }}
        <p class="aide mt-6 flex items-center gap-2"><x-core::icone nom="bouclier" taille="14" /> Accès réservé · connexion chiffrée · chaque connexion est journalisée.</p>
    </section>
    <section class="hidden lg:flex items-center justify-center p-12 bg-black text-white relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-or/20 blur-3xl" aria-hidden="true"></div>
        <div class="relative max-w-md">
            <p class="micro text-or">Donalde · secrétaire générale IA</p>
            <h2 class="text-4xl mt-4 text-white">Un seul planning.<br>Un suivi dynamique.<br><span class="bg-or text-black px-2 -mx-1">Une plume.</span></h2>
            <ul class="mt-8 flex flex-col gap-3 text-sm text-white/80">
                <li class="flex items-center gap-3"><x-core::icone nom="soleil" class="text-or" /> Briefing à 7 h, rapport à 18 h 30</li>
                <li class="flex items-center gap-3"><x-core::icone nom="tache" class="text-or" /> Cabinet, famille, Église, études, social</li>
                <li class="flex items-center gap-3"><x-core::icone nom="cadenas" class="text-or" /> Elle propose, vous validez</li>
            </ul>
        </div>
    </section>
</main>
</x-core::layouts.base>
