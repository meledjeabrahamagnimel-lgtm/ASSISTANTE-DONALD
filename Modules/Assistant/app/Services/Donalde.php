<?php

namespace Modules\Assistant\Services;

use Illuminate\Support\Str;
use Modules\Assistant\Contracts\MoteurDonalde;
use Modules\Assistant\Models\Conversation;
use Modules\Assistant\Models\Message;

/**
 * Point d'entrée unique pour parler à Donalde, quel que soit le canal
 * (application, WhatsApp, rituels).
 */
class Donalde
{
    public function __construct(private MoteurDonalde $moteur) {}

    public function demander(string $texte, ?Conversation $conversation = null, string $canal = 'application', ?string $consigne = null): Message
    {
        $conversation ??= Conversation::query()->create([
            'titre' => Str::limit($texte, 60),
            'canal' => $canal,
        ]);

        $conversation->ajouter('user', $texte);
        $reponse = $this->moteur->repondre($conversation, $texte, $consigne);

        return $conversation->ajouter('assistant', $reponse->texte, $reponse->actions, $reponse->jetonsEntree, $reponse->jetonsSortie);
    }
}
