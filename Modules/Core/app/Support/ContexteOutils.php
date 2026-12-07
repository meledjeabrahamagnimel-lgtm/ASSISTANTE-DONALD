<?php

namespace Modules\Core\Support;

/**
 * Contexte de la demande en cours, transmis aux outils de Donald : la
 * conversation et le message de l'utilisateur qui a déclenché l'appel.
 * Vide hors d'une discussion (agent de fond, rituels, résumés).
 */
class ContexteOutils
{
    private ?int $conversationId = null;

    private ?int $messageUtilisateurId = null;

    public function definir(int $conversationId, int $messageUtilisateurId): void
    {
        $this->conversationId = $conversationId;
        $this->messageUtilisateurId = $messageUtilisateurId;
    }

    public function effacer(): void
    {
        $this->conversationId = null;
        $this->messageUtilisateurId = null;
    }

    public function conversationId(): ?int
    {
        return $this->conversationId;
    }

    public function messageUtilisateurId(): ?int
    {
        return $this->messageUtilisateurId;
    }
}
