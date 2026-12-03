<x-core::layouts.auth titre="Nouveau mot de passe">
    <h1 class="text-3xl md:text-4xl mt-10">Nouveau mot de passe</h1>
    <p class="muted mt-2 max-w-md">12 caractères minimum, avec majuscules, minuscules et chiffres. Les mots de passe connus des fuites publiques sont refusés.</p>

    <form method="POST" action="{{ route('core.mot-de-passe.reinitialiser') }}" class="carte p-6 mt-8 max-w-md flex flex-col gap-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-core::champ nom="email" libelle="Adresse e-mail" type="email" :valeur="$email" requis autocomplete="username" />
        <x-core::champ nom="password" libelle="Nouveau mot de passe" type="password" requis autocomplete="new-password" />
        <x-core::champ nom="password_confirmation" libelle="Confirmation" type="password" requis autocomplete="new-password" />
        <button class="btn btn-noir btn-lg w-full"><x-core::icone nom="cadenas" /> Enregistrer</button>
    </form>
</x-core::layouts.auth>
