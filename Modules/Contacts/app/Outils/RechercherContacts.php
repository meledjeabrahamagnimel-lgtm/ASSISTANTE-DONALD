<?php

namespace Modules\Contacts\Outils;

use Modules\Contacts\Models\Contact;
use Modules\Core\Contracts\OutilDonalde;

class RechercherContacts implements OutilDonalde
{
    public function nom(): string
    {
        return 'rechercher_contacts';
    }

    public function description(): string
    {
        return 'Cherche des contacts personnels ou professionnels (nom, téléphone, e-mail) et renvoie leurs fiches avec leur identifiant, avant de les modifier ou de les supprimer.';
    }

    public function schema(): array
    {
        return [
            'type' => 'object',
            'properties' => ['recherche' => ['type' => 'string']],
            'required' => ['recherche'],
        ];
    }

    public function executer(array $parametres): array
    {
        $texte = '%'.trim((string) $parametres['recherche']).'%';
        $contacts = Contact::query()
            ->where(fn ($q) => $q->where('nom', 'like', $texte)->orWhere('telephone', 'like', $texte)->orWhere('email', 'like', $texte))
            ->orderBy('nom')
            ->limit(10)
            ->get();

        return [
            'ok' => true,
            'resume' => $contacts->count().' contact(s) trouvé(s).',
            'contacts' => $contacts->map(fn (Contact $c): array => [
                'id' => $c->id,
                'nom' => $c->nom,
                'relation' => Contact::RELATIONS[$c->relation] ?? $c->relation,
                'telephone' => $c->telephone,
                'whatsapp' => $c->whatsapp,
                'email' => $c->email,
                'canal_prefere' => $c->canal_prefere,
            ])->all(),
        ];
    }
}
