<?php

namespace Modules\Contacts\Providers;

use Modules\Contacts\Outils\EnregistrerContact;
use Modules\Contacts\Outils\PreparerMessage;
use Modules\Contacts\Outils\RechercherContacts;
use Modules\Contacts\Outils\SupprimerContact;
use Modules\Core\Support\Navigation;
use Modules\Core\Support\Outils;
use Nwidart\Modules\Support\ModuleServiceProvider;

class ContactsServiceProvider extends ModuleServiceProvider
{
    protected string $name = 'Contacts';

    protected string $nameLower = 'contacts';

    /** @var string[] */
    protected array $providers = [
        EventServiceProvider::class,
        RouteServiceProvider::class,
    ];

    public function boot(): void
    {
        parent::boot();

        $this->app->make(Navigation::class)->ajouter('contacts', 'Contacts', 'contacts.index', 'contacts', 70, groupe: 'relations');
        $this->app->make(Outils::class)->enregistrer(PreparerMessage::class, RechercherContacts::class, EnregistrerContact::class, SupprimerContact::class);
    }
}
