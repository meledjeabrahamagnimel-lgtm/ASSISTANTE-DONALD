<?php

namespace Modules\Contacts\Outils;

use Modules\Contacts\Models\Contact;
use Modules\Core\Contracts\OutilDonalde;
use Modules\Core\Models\AuditLog;

class SupprimerContact implements OutilDonalde
{
    public function nom(): string
    {
        return 'supprimer_contact';
    }

    public function description(): string
    {
        return "Supprime définitivement un contact (identifiant obtenu via rechercher_contacts) quand l'utilisateur le demande.";
    }

    public function schema(): array
    {
        return [
            'type' => 'object',
            'properties' => ['id' => ['type' => 'integer']],
            'required' => ['id'],
        ];
    }

    public function executer(array $parametres): array
    {
        $contact = Contact::query()->find($parametres['id']);
        if (! $contact) {
            return ['ok' => false, 'erreur' => 'Contact introuvable.'];
        }

        AuditLog::noter('contact.supprime', $contact, ['nom' => $contact->nom], 'donalde');
        $contact->delete();

        return ['ok' => true, 'resume' => "Contact « {$contact->nom} » supprimé."];
    }
}
