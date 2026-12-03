<?php

namespace Modules\Mobile\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Jeton d'accès d'un appareil mobile. Seule son empreinte SHA-256 est stockée :
 * une fuite de la base ne donne accès à aucun compte.
 *
 * @property int $id
 * @property int $user_id
 * @property string $appareil
 * @property string $empreinte
 * @property ?string $ip
 * @property ?Carbon $derniere_utilisation_at
 * @property Carbon $expire_at
 */
#[Hidden(['empreinte'])]
class JetonMobile extends Model
{
    protected $table = 'jetons_mobiles';

    protected $fillable = ['appareil', 'empreinte', 'ip', 'derniere_utilisation_at', 'expire_at'];

    protected function casts(): array
    {
        return ['derniere_utilisation_at' => 'datetime', 'expire_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Crée un jeton pour l'appareil et renvoie sa valeur en clair (affichée une seule fois).
     *
     * @return array{0: self, 1: string}
     */
    public static function emettre(User $utilisateur, string $appareil, ?string $ip): array
    {
        $max = (int) config('mobile.jetons.max_par_utilisateur', 5);
        $anciens = self::query()->where('user_id', $utilisateur->id)->latest('id')->skip($max - 1)->take(PHP_INT_MAX)->pluck('id');
        self::query()->whereIn('id', $anciens)->delete();

        $clair = 'dnd_'.Str::random(60);
        $jeton = new self([
            'appareil' => Str::limit(strip_tags($appareil), 97),
            'empreinte' => self::empreinte($clair),
            'ip' => $ip,
            'derniere_utilisation_at' => now(),
            'expire_at' => now()->addDays((int) config('mobile.jetons.duree_jours', 30)),
        ]);
        $jeton->user_id = $utilisateur->id;
        $jeton->save();

        return [$jeton, $clair];
    }

    public static function empreinte(string $clair): string
    {
        return hash('sha256', $clair);
    }

    public static function trouver(string $clair): ?self
    {
        if (! str_starts_with($clair, 'dnd_') || strlen($clair) !== 64) {
            return null;
        }

        return self::query()->with('utilisateur')->where('empreinte', self::empreinte($clair))->where('expire_at', '>', now())->first();
    }
}
