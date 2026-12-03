<x-core::layouts.app titre="Utilisateurs">
    <x-core::titre surtitre="Super administration" titre="Comptes d'accès" sous="Un compte est créé par invitation : la personne reçoit un lien pour choisir son mot de passe. Aucun mot de passe ne transite par l'administrateur." />
    @include('administration::partials.onglets')

    <div class="grid lg:grid-cols-[1fr_360px] gap-6 items-start">
        <section class="carte overflow-x-auto">
            <table class="tableau">
                <thead><tr><th>Nom</th><th>Rôle</th><th>2FA</th><th>Dernière connexion</th><th></th></tr></thead>
                <tbody>
                @foreach($utilisateurs as $u)
                    <tr>
                        <td><b>{{ $u->name }}</b><br><span class="aide">{{ $u->email }}</span></td>
                        <td colspan="1">
                            <form method="POST" action="{{ route('admin.utilisateurs.update', $u) }}" class="flex items-center gap-2" id="maj-{{ $u->id }}">
                                @csrf @method('PUT')
                                <select name="role" class="saisie !min-h-[36px] !py-1 text-sm" data-soumission-auto>
                                    @foreach($roles as $valeur => $libelle)<option value="{{ $valeur }}" @selected($u->role->value === $valeur)>{{ $libelle }}</option>@endforeach
                                </select>
                                <select name="actif" class="saisie !min-h-[36px] !py-1 text-sm" data-soumission-auto>
                                    <option value="1" @selected($u->actif)>Actif</option>
                                    <option value="0" @selected(! $u->actif)>Désactivé</option>
                                </select>
                            </form>
                        </td>
                        <td>@if($u->doubleAuthActive())<span class="badge b-ok">Active</span>@else<span class="badge b-alerte">Inactive</span>@endif</td>
                        <td class="aide">{{ $u->derniere_connexion_at?->diffForHumans() ?? 'Jamais' }}</td>
                        <td>
                            @if($u->doubleAuthActive() && ! $u->is(auth()->user()))
                                <form method="POST" action="{{ route('admin.utilisateurs.double-auth', $u) }}" data-confirmer="Réinitialiser la double authentification de {{ $u->name }} ?">@csrf @method('DELETE')<button class="btn btn-texte btn-sm">Réinitialiser 2FA</button></form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </section>
        <form method="POST" action="{{ route('admin.utilisateurs.store') }}" class="carte p-6 flex flex-col gap-4">
            @csrf
            <p class="micro">Nouveau compte</p>
            <x-core::champ nom="name" libelle="Nom" requis />
            <x-core::champ nom="email" libelle="Adresse e-mail" type="email" requis />
            <x-core::champ nom="role" libelle="Rôle" :options="$roles" valeur="collaborateur" requis />
            <button class="btn btn-noir"><x-core::icone nom="mail" /> Inviter</button>
        </form>
    </div>
</x-core::layouts.app>
