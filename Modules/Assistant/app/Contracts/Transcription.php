<?php

namespace Modules\Assistant\Contracts;

/**
 * Transcription vocale côté serveur (notes vocales WhatsApp, réunions — V2).
 * Dans l'application, la dictée passe par la reconnaissance vocale du navigateur.
 */
interface Transcription
{
    public function estConfiguree(): bool;

    public function transcrire(string $cheminAudio, string $langue = 'fr'): string;
}
