<?php

namespace Modules\Contacts\Services;

use Modules\Contacts\Models\Contact;

/**
 * Construit les liens d'exécution « avec toi » (cahier §9) : le message s'ouvre
 * déjà rédigé, l'utilisateur appuie lui-même sur Envoyer. Rien ne part seul vers un tiers.
 */
class Aiguillage
{
    public static function numero(?string $numero): ?string
    {
        if (! $numero) {
            return null;
        }
        $chiffres = preg_replace('/\D+/', '', $numero) ?? '';

        // Numéro ivoirien local à 10 chiffres : préfixe 225.
        if (strlen($chiffres) === 10) {
            $chiffres = '225'.$chiffres;
        }

        return $chiffres ?: null;
    }

    /**
     * @return array{libelle: string, url: string}|null
     */
    public function lien(Contact $contact, string $canal, string $message = '', ?string $objet = null): ?array
    {
        $texte = rawurlencode($message);

        return match ($canal) {
            'whatsapp' => ($n = self::numero($contact->whatsapp ?? $contact->telephone)) ? ['libelle' => 'Ouvrir WhatsApp', 'url' => "https://wa.me/{$n}?text={$texte}"] : null,
            'sms' => ($n = self::numero($contact->telephone ?? $contact->whatsapp)) ? ['libelle' => 'Ouvrir les SMS', 'url' => "sms:+{$n}?body={$texte}"] : null,
            'mail' => $contact->email ? ['libelle' => 'Ouvrir le mail', 'url' => 'mailto:'.$contact->email.'?subject='.rawurlencode($objet ?? '').'&body='.$texte] : null,
            'appel' => ($n = self::numero($contact->telephone ?? $contact->whatsapp)) ? ['libelle' => 'Appeler', 'url' => "tel:+{$n}"] : null,
            default => null,
        };
    }
}
