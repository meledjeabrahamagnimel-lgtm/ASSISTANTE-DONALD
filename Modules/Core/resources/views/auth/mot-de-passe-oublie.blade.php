<x-core::layouts.auth titre="Mot de passe oublié">
    <h2 class="text-2xl">Mot de passe oublié</h2>
    <p class="muted text-sm mt-1">Saisissez votre adresse : si elle correspond à un compte, vous recevrez un lien valable 60 minutes.</p>

    <form method="POST" action="{{ route('core.mot-de-passe.envoyer') }}" class="mt-6 flex flex-col gap-4">
        @csrf
        <x-core::champ nom="email" libelle="Adresse e-mail" type="email" requis autocomplete="username" autofocus />
        <button class="btn btn-noir btn-lg w-full"><x-core::icone nom="mail" /> Recevoir le lien</button>
        <a href="{{ route('login') }}" class="btn btn-texte"><x-core::icone nom="retour" /> Retour à la connexion</a>
    </form>
</x-core::layouts.auth>
