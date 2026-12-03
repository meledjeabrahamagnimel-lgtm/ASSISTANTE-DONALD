<x-core::layouts.auth titre="Nouveau mot de passe">
    <h2 class="text-2xl">Nouveau mot de passe</h2>
    <p class="muted text-sm mt-1">12 caractères minimum, avec majuscules, minuscules et chiffres. Les mots de passe connus des fuites publiques sont refusés.</p>

    <form method="POST" action="{{ route('core.mot-de-passe.reinitialiser') }}" class="mt-6 flex flex-col gap-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-core::champ nom="email" libelle="Adresse e-mail" type="email" :valeur="$email" requis autocomplete="username" />
        <x-core::champ nom="password" libelle="Nouveau mot de passe" type="password" requis autocomplete="new-password" />
        <x-core::champ nom="password_confirmation" libelle="Confirmation" type="password" requis autocomplete="new-password" />
        <button class="btn btn-noir btn-lg w-full"><x-core::icone nom="cadenas" /> Enregistrer</button>
    </form>
</x-core::layouts.auth>
