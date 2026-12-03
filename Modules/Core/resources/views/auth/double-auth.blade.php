<x-core::layouts.auth titre="Double authentification">
    <h1 class="text-3xl md:text-4xl mt-10">Vérification</h1>
    <p class="muted mt-2 max-w-md">Saisissez le code à 6 chiffres de votre application d'authentification, ou l'un de vos codes de secours.</p>

    <form method="POST" action="{{ route('core.double-auth.verifier') }}" class="carte p-6 mt-8 max-w-md flex flex-col gap-4">
        @csrf
        <x-core::champ nom="code" libelle="Code" requis autocomplete="one-time-code" inputmode="numeric" autofocus />
        <button class="btn btn-noir btn-lg w-full"><x-core::icone nom="bouclier" /> Vérifier</button>
        <a href="{{ route('login') }}" class="btn btn-texte"><x-core::icone nom="retour" /> Recommencer</a>
    </form>
</x-core::layouts.auth>
