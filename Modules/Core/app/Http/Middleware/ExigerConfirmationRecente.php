<?php

namespace Modules\Core\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Authentification renforcée (« step-up ») : les actions sensibles (connexions,
 * sécurité du compte, futurs paiements) exigent d'avoir ressaisi le mot de passe
 * — et le code 2FA s'il est actif — depuis moins de N minutes.
 */
class ExigerConfirmationRecente
{
    public const CLE = 'securite.confirme_a';

    public function handle(Request $request, Closure $next, int $minutes = 10): Response
    {
        if (time() - (int) $request->session()->get(self::CLE, 0) > $minutes * 60) {
            $request->session()->put('url.intended', $request->isMethod('GET') ? $request->fullUrl() : url()->previous());

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Confirmation de sécurité requise.'], 423);
            }

            return redirect()->route('core.confirmation');
        }

        return $next($request);
    }
}
