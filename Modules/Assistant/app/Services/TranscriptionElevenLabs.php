<?php

namespace Modules\Assistant\Services;

use Illuminate\Support\Facades\Http;
use Modules\Assistant\Contracts\Transcription;

/**
 * Transcription des notes vocales (WhatsApp, réunions) avec ElevenLabs Speech-to-Text.
 */
class TranscriptionElevenLabs implements Transcription
{
    /**
     * @param  array{cle_api: ?string}  $config
     */
    public function __construct(private array $config) {}

    public function estConfiguree(): bool
    {
        return filled($this->config['cle_api']);
    }

    public function transcrire(string $cheminAudio, string $langue = 'fr'): string
    {
        return (string) Http::withHeaders(['xi-api-key' => $this->config['cle_api']])
            ->timeout(120)
            ->attach('file', (string) file_get_contents($cheminAudio), basename($cheminAudio))
            ->post('https://api.elevenlabs.io/v1/speech-to-text', ['model_id' => 'scribe_v1', 'language_code' => $langue])
            ->throw()
            ->json('text');
    }
}
