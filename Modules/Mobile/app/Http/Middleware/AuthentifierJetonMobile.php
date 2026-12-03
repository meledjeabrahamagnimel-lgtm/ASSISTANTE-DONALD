<?php

namespace Modules\Mobile\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Mobile\Models\JetonMobile;
use Symfony\Component\HttpFoundation\Response;

/**
 * Authentifie l'application mobile par jeton porteur (Authorization: Bearer …).
 * Jeton expiré, révoqué ou compte désactivé : 401, l'application redemande la connexion.
 */
class AuthentifierJetonMobile
{
    public const ATTRIBUT = 'jeton_mobile';

    public function handle(Request $request, Closure $next): Response
    {
        $jeton = ($clair = $request->bearerToken()) ? JetonMobile::trouver($clair) : null;

        if ($jeton === null || ! $jeton->utilisateur?->actif) {
            return response()->json(['message' => 'Session expirée. Reconnectez-vous.'], 401, ['WWW-Authenticate' => 'Bearer']);
        }

        if ($jeton->derniere_utilisation_at === null || $jeton->derniere_utilisation_at->lt(now()->subMinutes(5))) {
            $jeton->forceFill(['derniere_utilisation_at' => now(), 'ip' => $request->ip()])->saveQuietly();
        }

        Auth::setUser($jeton->utilisateur);
        $request->setUserResolver(fn () => $jeton->utilisateur);
        $request->attributes->set(self::ATTRIBUT, $jeton);

        return $next($request);
    }
}
