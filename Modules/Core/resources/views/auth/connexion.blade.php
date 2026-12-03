<x-core::layouts.auth titre="Connexion">
    <h1 class="text-3xl md:text-4xl mt-10">Bon retour.</h1>
    <p class="muted mt-2 max-w-md">Connectez-vous pour retrouver votre journée.</p>

    <form method="POST" action="{{ route('core.connexion') }}" class="carte p-6 mt-8 max-w-md flex flex-col gap-4 apparait">
        @csrf
        <x-core::champ nom="email" libelle="Adresse e-mail" type="email" requis autocomplete="username" autofocus />
        <x-core::champ nom="password" libelle="Mot de passe" type="password" requis autocomplete="current-password" />
        <div class="flex items-center justify-between gap-3 flex-wrap">
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="souvenir" value="1" class="accent-black w-4 h-4"> Rester connecté</label>
            <a href="{{ route('core.mot-de-passe.demande') }}" class="text-sm font-bold text-black">Mot de passe oublié ?</a>
        </div>
        <button class="btn btn-noir btn-lg w-full"><x-core::icone nom="cadenas" /> Se connecter</button>
    </form>
</x-core::layouts.auth>
