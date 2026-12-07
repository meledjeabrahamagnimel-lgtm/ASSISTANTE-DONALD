<?php

namespace Modules\Core\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\Core\Models\Mesure;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mesure le temps de réponse de chaque page nommée de l'application.
 */
class MesurerTempsDeReponse
{
    public function handle(Request $request, Closure $next): Response
    {
        $debut = defined('LARAVEL_START') ? LARAVEL_START : microtime(true);
        $reponse = $next($request);

        $nom = $request->route()?->getName();
        if ($nom !== null) {
            Mesure::noter('page', $request->method().' '.$nom, $debut, $reponse->getStatusCode() < 500, $reponse->getStatusCode());
        }

        return $reponse;
    }
}
