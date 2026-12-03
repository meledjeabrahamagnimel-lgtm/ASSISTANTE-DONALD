<?php

namespace Modules\Core\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Modules\Core\Models\AuditLog;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pièges à robots : les chemins classiquement sondés (/admin, /wp-admin, /.env,
 * /api/v1…) répondent 404 ; au-delà du seuil, l'adresse IP est bloquée.
 */
class BloquerSondes
{
    /**
     * Motifs sondés par les scanners automatiques (comparés au chemin, sans « / » initial).
     *
     * @var list<string>
     */
    private const PIEGES = [
        '#^(admin|administrator|administration|superadmin|super-admin|backend|manager|cpanel|panel)(/|$)#i',
        '#^api/v[0-9]+(/|$)#i',
        '#^(wp-admin|wp-login\.php|wp-content|wp-includes|xmlrpc\.php|wordpress)(/|$)#i',
        '#^(phpmyadmin|pma|myadmin|adminer|mysql)(/|$)#i',
        '#^\.(env|git|svn|htaccess|aws|ssh|DS_Store)#i',
        '#^(vendor|storage|config|database|bootstrap)/#i',
        '#^(cgi-bin|server-status|actuator|telescope|horizon|_ignition)(/|$)#i',
        '#\.(php|asp|aspx|jsp|sql|bak|zip|tar|gz|ini|log|yml|yaml)$#i',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $cle = 'sondes|'.$request->ip();

        if (Cache::get($cle.'|bloque')) {
            abort(403);
        }

        $chemin = ltrim($request->path(), '/');
        if ($chemin !== 'index.php' && $this->estUnPiege($chemin)) {
            $essais = Cache::increment($cle);
            if ($essais === 1) {
                Cache::put($cle, 1, now()->addHour());
            }

            if ($essais >= config('core.sondes.seuil', 8)) {
                Cache::put($cle.'|bloque', true, now()->addMinutes((int) config('core.sondes.blocage_minutes', 60)));
                AuditLog::noter('securite.ip_bloquee', details: ['ip' => $request->ip(), 'dernier_chemin' => mb_substr($chemin, 0, 120)], acteur: 'systeme');
            }

            Log::notice('Sonde bloquée', ['ip' => $request->ip(), 'chemin' => mb_substr($chemin, 0, 120)]);
            abort(404);
        }

        return $next($request);
    }

    private function estUnPiege(string $chemin): bool
    {
        $reserves = [config('core.chemins.administration'), config('core.chemins.api')];
        foreach ($reserves as $prefixe) {
            if ($prefixe && ($chemin === $prefixe || str_starts_with($chemin, $prefixe.'/'))) {
                return false;
            }
        }

        foreach (self::PIEGES as $motif) {
            if (preg_match($motif, $chemin) === 1) {
                return true;
            }
        }

        return false;
    }
}
