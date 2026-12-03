<?php

namespace Modules\Mobile\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\Core\Models\AuditLog;
use Modules\Mobile\Http\Resources\AppareilResource;
use Modules\Mobile\Http\Resources\VersionResource;
use Modules\Mobile\Models\JetonMobile;
use Modules\Mobile\Models\VersionApplication;

/**
 * Appareils connectés au compte et vérification des mises à jour de l'APK.
 */
class AppareilsController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return AppareilResource::collection(JetonMobile::query()->where('user_id', $request->user()->id)->latest('derniere_utilisation_at')->get());
    }

    public function destroy(Request $request, int $appareil): JsonResponse
    {
        $jeton = JetonMobile::query()->where('user_id', $request->user()->id)->findOrFail($appareil);
        AuditLog::noter('securite.appareil_revoque', $request->user(), ['appareil' => $jeton->appareil, 'canal' => 'mobile']);
        $jeton->delete();

        return response()->json(['message' => 'Appareil déconnecté.']);
    }

    public function version(Request $request): JsonResponse
    {
        $courante = VersionApplication::courante();
        $installee = (int) $request->query('code_version', 0);

        return response()->json([
            'derniere' => $courante ? new VersionResource($courante) : null,
            'mise_a_jour' => $courante !== null && $installee > 0 && $courante->code_version > $installee,
            'obligatoire' => $courante !== null && $installee > 0 && VersionApplication::query()->publiees()->where('code_version', '>', $installee)->where('obligatoire', true)->exists(),
        ]);
    }
}
