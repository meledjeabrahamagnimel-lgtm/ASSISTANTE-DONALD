<x-core::layouts.app titre="Fonctionnalités">
    <x-core::titre surtitre="Plateforme" titre="Fonctionnalités" sous="Activez ou suspendez un module de l’application sans toucher au code. Les modules socles restent toujours actifs." />

    <section class="carte">
        @foreach($modules as $module)
            <div class="ligne text-sm">
                <span class="flex-1 min-w-0">
                    <span class="block font-semibold">{{ $module['nom'] }}</span>
                    <span class="aide block">{{ $module['description'] }}</span>
                </span>
                @if($module['socle'])
                    <span class="badge b-noir">Socle</span>
                @else
                    <span class="badge {{ $module['actif'] ? 'b-ok' : '' }}">{{ $module['actif'] ? 'Actif' : 'Suspendu' }}</span>
                    <form method="POST" action="{{ route('admin.fonctionnalites.basculer', $module['nom']) }}" data-confirmer="{{ $module['actif'] ? 'Suspendre le module '.$module['nom'].' ?' : 'Activer le module '.$module['nom'].' ?' }}">
                        @csrf
                        <button class="btn btn-blanc btn-sm">{{ $module['actif'] ? 'Suspendre' : 'Activer' }}</button>
                    </form>
                @endif
            </div>
        @endforeach
    </section>
</x-core::layouts.app>
