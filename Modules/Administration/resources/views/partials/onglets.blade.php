@php
    $onglets = [
        'admin.index' => ['Vue d’ensemble', 'serveur'],
        'admin.connexions.index' => ['Connexions', 'cle'],
        'admin.coffre.index' => ['Coffre de clés', 'cadenas'],
        'admin.utilisateurs.index' => ['Utilisateurs', 'utilisateurs'],
        'admin.journal.index' => ['Journal d’audit', 'journal'],
    ];
    if (Route::has('mobile.versions.index')) {
        $onglets['mobile.versions.index'] = ['Application mobile', 'telephone'];
    }
@endphp
<nav class="flex flex-wrap gap-2 mb-6" aria-label="Administration">
    @foreach($onglets as $route => [$libelle, $icone])
        <a href="{{ route($route) }}" class="seg {{ request()->routeIs($route) ? 'actif' : '' }}"><x-core::icone :nom="$icone" taille="16" /> {{ $libelle }}</a>
    @endforeach
</nav>
