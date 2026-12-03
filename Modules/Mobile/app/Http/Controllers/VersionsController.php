<?php

namespace Modules\Mobile\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;
use Illuminate\View\View;
use Modules\Core\Models\AuditLog;
use Modules\Mobile\Models\JetonMobile;
use Modules\Mobile\Models\VersionApplication;

/**
 * Super administration : dépôt des versions de l'APK et suivi des appareils connectés.
 */
class VersionsController extends Controller
{
    public function index(): View
    {
        return view('mobile::versions', [
            'versions' => VersionApplication::query()->orderByDesc('code_version')->get(),
            'appareils' => JetonMobile::query()->with('utilisateur:id,name')->where('expire_at', '>', now())->latest('derniere_utilisation_at')->get(),
            'tailleMax' => (int) config('mobile.apk.taille_max_mo', 150),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $tailleMax = (int) config('mobile.apk.taille_max_mo', 150);
        $donnees = $request->validate([
            'version' => ['required', 'string', 'max:30', 'regex:/^\d+(\.\d+){0,3}([.-][0-9A-Za-z]+)?$/'],
            'code_version' => ['required', 'integer', 'min:1', 'unique:versions_application,code_version'],
            'notes' => ['nullable', 'string', 'max:3000'],
            'obligatoire' => ['sometimes', 'boolean'],
            'apk' => ['required', 'file', 'max:'.($tailleMax * 1024)],
        ], ['version.regex' => 'Format attendu : 1.0.0'], ['code_version' => 'code de version', 'apk' => 'fichier APK']);

        /** @var UploadedFile $apk */
        $apk = $donnees['apk'];
        $validateur = validator([], []);
        $validateur->after(function (Validator $v) use ($apk): void {
            $entete = (string) file_get_contents($apk->getRealPath(), length: 4);
            if ($entete !== "PK\x03\x04" || strtolower($apk->getClientOriginalExtension()) !== 'apk') {
                $v->errors()->add('apk', 'Le fichier doit être un APK Android (.apk).');
            }
        });
        $validateur->validate();

        $chemin = $apk->storeAs(config('mobile.apk.dossier', 'application-mobile'), 'donalde-'.$donnees['code_version'].'-'.Str::random(8).'.apk', ['disk' => config('mobile.apk.disque', 'local')]);

        $version = VersionApplication::query()->create([
            'version' => $donnees['version'],
            'code_version' => $donnees['code_version'],
            'notes' => $donnees['notes'] ?? null,
            'obligatoire' => $request->boolean('obligatoire'),
            'fichier' => $chemin,
            'taille' => $apk->getSize(),
            'sha256' => hash_file('sha256', $apk->getRealPath()),
            'publiee' => true,
            'publie_par' => $request->user()->id,
        ]);
        AuditLog::noter('mobile.version_publiee', $version, ['version' => $version->version]);

        return redirect()->route('mobile.versions.index')->with('succes', "Version {$version->version} publiée : le lien de téléchargement la propose désormais.");
    }

    public function basculer(VersionApplication $version): RedirectResponse
    {
        $version->update(['publiee' => ! $version->publiee]);
        AuditLog::noter($version->publiee ? 'mobile.version_publiee' : 'mobile.version_retiree', $version, ['version' => $version->version]);

        return back()->with('succes', "Version {$version->version} ".($version->publiee ? 'publiée.' : 'retirée du téléchargement.'));
    }

    public function destroy(VersionApplication $version): RedirectResponse
    {
        Storage::disk(config('mobile.apk.disque', 'local'))->delete($version->fichier);
        AuditLog::noter('mobile.version_supprimee', $version, ['version' => $version->version]);
        $version->delete();

        return back()->with('succes', "Version {$version->version} supprimée.");
    }

    public function revoquer(JetonMobile $jeton): RedirectResponse
    {
        AuditLog::noter('securite.appareil_revoque', $jeton->utilisateur, ['appareil' => $jeton->appareil]);
        $jeton->delete();

        return back()->with('succes', 'Appareil déconnecté.');
    }
}
