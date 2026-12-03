<?php

namespace Modules\Mobile\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Modules\Mobile\Models\VersionApplication;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Page publique de téléchargement de l'application Android (APK).
 * L'APK ne contient aucun secret : l'accès aux données exige une connexion.
 */
class TelechargementController extends Controller
{
    public function page(): View
    {
        return view('mobile::telecharger', ['version' => VersionApplication::courante()]);
    }

    public function fichier(): StreamedResponse
    {
        $version = VersionApplication::courante() ?? abort(404);
        $disque = Storage::disk(config('mobile.apk.disque', 'local'));
        abort_unless($disque->exists($version->fichier), 404);

        $version->increment('telechargements');

        return $disque->download($version->fichier, $version->nomFichier(), [
            'Content-Type' => 'application/vnd.android.package-archive',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store',
        ]);
    }
}
