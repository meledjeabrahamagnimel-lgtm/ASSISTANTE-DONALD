<?php

namespace Modules\Contacts\Outils;

use Modules\Contacts\Models\Contact;
use Modules\Core\Contracts\OutilDonalde;
use Modules\Core\Models\AuditLog;

class EnregistrerContact implements OutilDonalde
{
    public function nom(): string
    {
        return 'enregistrer_contact';
    }

    public function description(): string
    {
        return "Crée directement un contact, ou modifie sa fiche si 'id' est fourni (identifiant obtenu via rechercher_contacts). Seuls les champs fournis changent.";
    }

    public function schema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'id' => ['type' => 'integer', 'description' => 'Absent pour une création'],
                'nom' => ['type' => 'string'],
                'relation' => ['type' => 'string', 'enum' => array_keys(Contact::RELATIONS)],
                'civilite' => ['type' => 'string'],
                'telephone' => ['type' => 'string'],
                'whatsapp' => ['type' => 'string'],
                'email' => ['type' => 'string'],
                'canal_prefere' => ['type' => 'string', 'enum' => array_keys(Contact::CANAUX)],
                'notes' => ['type' => 'string'],
            ],
        ];
    }

    public function executer(array $parametres): array
    {
        $contact = isset($parametres['id']) ? Contact::query()->find($parametres['id']) : new Contact;
        if (! $contact) {
            return ['ok' => false, 'erreur' => 'Contact introuvable.'];
        }
        if (! $contact->exists && blank($parametres['nom'] ?? null)) {
            return ['ok' => false, 'erreur' => 'Le nom est obligatoire pour une création.'];
        }

        $contact->fill(array_intersect_key($parametres, array_flip(['nom', 'relation', 'civilite', 'telephone', 'whatsapp', 'email', 'canal_prefere', 'notes'])));
        $creation = ! $contact->exists;
        $contact->save();

        AuditLog::noter($creation ? 'contact.cree' : 'contact.modifie', $contact, ['nom' => $contact->nom], 'donalde');

        return ['ok' => true, 'id' => $contact->id, 'resume' => "Contact « {$contact->nom} » ".($creation ? 'créé' : 'mis à jour').'.'];
    }
}
