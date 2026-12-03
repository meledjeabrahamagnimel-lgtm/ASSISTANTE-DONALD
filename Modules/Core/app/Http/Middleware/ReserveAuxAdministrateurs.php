<?php

namespace Modules\Core\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

/**
 * L'espace d'administration n'existe pas (404) pour qui n'est pas super
 * administrateur connecté : ni redirection vers la connexion, ni « accès refusé ».
 */
class ReserveAuxAdministrateurs
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user() !== null && Gate::forUser($request->user())->allows('administrer'), 404);

        return $next($request);
    }
}
