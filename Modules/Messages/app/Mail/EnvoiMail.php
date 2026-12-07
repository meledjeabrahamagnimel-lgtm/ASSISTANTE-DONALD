<?php

namespace Modules\Messages\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Modules\Messages\Models\Envoi;

/**
 * E-mail validé par l'utilisateur, envoyé en son nom (adresse de réponse : la sienne).
 */
class EnvoiMail extends Mailable
{
    public function __construct(public Envoi $envoi) {}

    public function envelope(): Envelope
    {
        $repondreA = config('messages.repondre_a') ?: config('mail.from.address');

        return new Envelope(
            from: new Address((string) config('mail.from.address'), (string) config('mail.from.name')),
            to: [new Address($this->envoi->destinataire_adresse, (string) $this->envoi->destinataire_nom)],
            replyTo: $repondreA ? [new Address((string) $repondreA)] : [],
            subject: $this->envoi->objet,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'messages::mails.envoi',
            text: 'messages::mails.envoi-texte',
            with: ['corps' => $this->envoi->corps],
        );
    }
}
