<x-core::layouts.base titre="Connexion">
<main class="min-h-screen grid lg:grid-cols-2">
    <section class="flex flex-col justify-center px-6 py-12 md:px-16">
        <x-core::marque grand />
        <h1 class="text-4xl md:text-5xl mt-10">Un seul planning.<br>Un suivi dynamique.<br><span class="bg-or px-2 -mx-1">Une plume.</span></h1>
        <p class="muted mt-5 max-w-md">Cabinet, famille, Église, études, vie sociale : Donalde tient vos engagements, vous relance et rédige avec la rigueur d'un financier et d'un juriste.</p>

        <form method="POST" action="{{ route('core.connexion') }}" class="carte p-6 mt-8 max-w-md flex flex-col gap-4 apparait">
            @csrf
            <x-core::champ nom="email" libelle="Adresse e-mail" type="email" requis autocomplete="username" autofocus />
            <x-core::champ nom="password" libelle="Mot de passe" type="password" requis autocomplete="current-password" />
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="souvenir" value="1" class="accent-black w-4 h-4"> Rester connecté sur cet appareil</label>
            <button class="btn btn-noir btn-lg w-full"><x-core::icone nom="cadenas" /> Se connecter</button>
        </form>
        <p class="aide mt-4 flex items-center gap-2"><x-core::icone nom="cadenas" taille="14" /> Accès réservé. Données hébergées sur votre serveur.</p>
    </section>
    <section class="hidden lg:flex items-center justify-center p-12">
        <div class="carte p-8 w-full max-w-md verre float">
            <div class="flex items-center justify-between"><p class="micro">Briefing · 07:00</p><span class="badge b-or">Exemple</span></div>
            <div class="flex gap-6 mt-6">
                <div class="text-center"><div class="anneau or" style="--p: 72"><b>72</b></div><p class="text-xs font-semibold mt-2">Parole tenue</p></div>
                <div class="text-center"><div class="anneau" style="--p: 14"><b>14</b></div><p class="text-xs font-semibold mt-2">Jours de chaîne</p></div>
            </div>
            <ul class="mt-6 flex flex-col gap-2 text-sm">
                <li class="flex items-center gap-2"><span class="feu feu-rouge"></span> Dépôt plans FDFP <span class="pole pole-cabinet ml-auto">Cabinet</span></li>
                <li class="flex items-center gap-2"><span class="feu feu-orange"></span> Loyer dans 3 jours <span class="pole pole-famille ml-auto">Famille</span></li>
                <li class="flex items-center gap-2"><span class="feu feu-vert"></span> Réunion des responsables <span class="pole pole-eglise ml-auto">Église</span></li>
            </ul>
        </div>
    </section>
</main>
</x-core::layouts.base>
