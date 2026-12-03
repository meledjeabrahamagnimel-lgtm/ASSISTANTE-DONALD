<x-core::layouts.auth titre="Mot de passe oublié">
    <h1 class="text-3xl md:text-4xl mt-10">Mot de passe oublié</h1>
    <p class="muted mt-2 max-w-md">Saisissez votre adresse : si elle correspond à un compte, vous recevrez un lien valable 60 minutes.</p>

    <form method="POST" action="{{ route('core.mot-de-passe.envoyer') }}" class="carte p-6 mt-8 max-w-md flex flex-col gap-4">
        @csrf
        <x-core::champ nom="email" libelle="Adresse e-mail" type="email" requis autocomplete="username" autofocus />
        <button class="btn btn-noir btn-lg w-full"><x-core::icone nom="mail" /> Recevoir le lien</button>
        <a href="{{ route('login') }}" class="btn btn-texte"><x-core::icone nom="retour" /> Retour à la connexion</a>
    </form>
</x-core::layouts.auth>
