<div class="flex flex-wrap gap-2 mb-6">
    <a href="{{ route('finances.index') }}" class="seg {{ request()->routeIs('finances.index') ? 'actif' : '' }}"><x-core::icone nom="finances" taille="15" /> Trésorerie</a>
    <a href="{{ route('finances.paiements.index') }}" class="seg {{ request()->routeIs('finances.paiements.*') ? 'actif' : '' }}"><x-core::icone nom="horloge" taille="15" /> Paiements récurrents</a>
    <a href="{{ route('finances.budget.index') }}" class="seg {{ request()->routeIs('finances.budget.*') ? 'actif' : '' }}"><x-core::icone nom="plan" taille="15" /> Budget</a>
</div>
