<?php

namespace Modules\Agenda\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Modules\Agenda\Contracts\SynchroCalendrier;
use Modules\Agenda\Models\Evenement;
use RuntimeException;

/**
 * Google Calendar API v3, un calendrier par pôle (config agenda.google.calendriers).
 *
 * Authentification OAuth 2.0 « hors ligne » : un jeton de rafraîchissement
 * obtenu une fois (voir docs/PLAN.md, phase 1) est échangé contre un jeton d'accès.
 */
class SynchroGoogle implements SynchroCalendrier
{
    private const API = 'https://www.googleapis.com/calendar/v3';

    /**
     * @param  array{client_id: ?string, client_secret: ?string, refresh_token: ?string, calendriers: array<string, ?string>}  $config
     */
    public function __construct(private array $config) {}

    public function estConfiguree(): bool
    {
        return filled($this->config['client_id']) && filled($this->config['client_secret']) && filled($this->config['refresh_token']);
    }

    public function pousser(Evenement $evenement): ?string
    {
        $calendrier = $this->calendrierDe($evenement);
        $corps = [
            'summary' => $evenement->titre,
            'location' => $evenement->lieu,
            'description' => $evenement->description,
            'start' => $evenement->toute_journee
                ? ['date' => $evenement->debut_at->toDateString()]
                : ['dateTime' => $evenement->debut_at->toRfc3339String(), 'timeZone' => config('app.timezone')],
            'end' => $evenement->toute_journee
                ? ['date' => $evenement->finEffective()->addDay()->toDateString()]
                : ['dateTime' => $evenement->finEffective()->toRfc3339String(), 'timeZone' => config('app.timezone')],
        ];

        $requete = Http::withToken($this->jeton())->acceptJson();
        $reponse = $evenement->google_event_id
            ? $requete->patch(self::API."/calendars/{$calendrier}/events/{$evenement->google_event_id}", $corps)
            : $requete->post(self::API."/calendars/{$calendrier}/events", $corps);

        return $reponse->throw()->json('id');
    }

    public function supprimer(Evenement $evenement): void
    {
        if (! $evenement->google_event_id) {
            return;
        }

        Http::withToken($this->jeton())
            ->delete(self::API."/calendars/{$this->calendrierDe($evenement)}/events/{$evenement->google_event_id}");
    }

    private function calendrierDe(Evenement $evenement): string
    {
        return urlencode($this->config['calendriers'][$evenement->pole->value] ?? 'primary');
    }

    private function jeton(): string
    {
        return Cache::remember('agenda.google.jeton', now()->addMinutes(50), function (): string {
            $jeton = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'client_id' => $this->config['client_id'],
                'client_secret' => $this->config['client_secret'],
                'refresh_token' => $this->config['refresh_token'],
                'grant_type' => 'refresh_token',
            ])->throw()->json('access_token');

            if (! is_string($jeton)) {
                throw new RuntimeException('Google n\'a pas renvoyé de jeton d\'accès.');
            }

            return $jeton;
        });
    }
}
