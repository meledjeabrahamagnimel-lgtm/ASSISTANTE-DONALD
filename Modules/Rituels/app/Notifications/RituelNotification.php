<?php

namespace Modules\Rituels\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Modules\Rituels\Models\Rapport;

class RituelNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Rapport $rapport) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return config('rituels.canaux', ['database', 'mail']);
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Donalde · '.$this->rapport->titre)
            ->view('rituels::mails.rapport', ['rapport' => $this->rapport]);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'titre' => $this->rapport->titre,
            'resume' => $this->rapport->introduction,
            'lien' => $this->rapport->conversation_id
                ? route('assistant.index', ['conversation' => $this->rapport->conversation_id])
                : route('rituels.show', $this->rapport),
            'alerte' => $this->rapport->aDesAlertes(),
        ];
    }
}
