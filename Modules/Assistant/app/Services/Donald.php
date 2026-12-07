<?php

namespace Modules\Assistant\Services;

use Illuminate\Support\Str;
use Modules\Assistant\Contracts\MoteurDonalde;
use Modules\Assistant\Models\Conversation;
use Modules\Assistant\Models\Message;
use Modules\Core\Support\ContexteOutils;

/**
 * Point d'entrée unique pour parler à Donald, quel que soit le canal
 * (application, WhatsApp, rituels).
 */
class Donald
{
    public function __construct(private MoteurDonalde $moteur, private ContexteOutils $contexte) {}

    public function demander(string $texte, ?Conversation $conversation = null, string $canal = 'application', ?string $consigne = null): Message
    {
        $conversation ??= Conversation::query()->create([
            'titre' => Str::limit($texte, 60),
            'canal' => $canal,
        ]);

        $messageUtilisateur = $conversation->ajouter('user', $texte);
        $this->contexte->definir($conversation->id, $messageUtilisateur->id);

        try {
            $reponse = $this->moteur->repondre($conversation, $texte, $consigne);
        } finally {
            $this->contexte->effacer();
        }

        return $conversation->ajouter('assistant', $reponse->texte, $reponse->actions, $reponse->jetonsEntree, $reponse->jetonsSortie);
    }
}
