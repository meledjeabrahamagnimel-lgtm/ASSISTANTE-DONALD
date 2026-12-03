<?php

namespace Modules\Contacts\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Contacts\Database\Factories\ContactFactory;

/**
 * @property int $id
 * @property string $nom
 * @property string $relation
 * @property ?string $telephone
 * @property ?string $whatsapp
 * @property ?string $email
 * @property string $canal_prefere
 * @property ?string $civilite
 */
class Contact extends Model
{
    /** @use HasFactory<ContactFactory> */
    use HasFactory;

    public const RELATIONS = [
        'client' => 'Client', 'famille' => 'Famille', 'eglise' => 'Église', 'ami' => 'Ami',
        'administration' => 'Administration', 'collaborateur' => 'Collaborateur', 'autre' => 'Autre',
    ];

    public const CANAUX = ['whatsapp' => 'WhatsApp', 'sms' => 'SMS', 'mail' => 'E-mail', 'appel' => 'Appel'];

    protected $table = 'contacts';

    protected $fillable = ['nom', 'relation', 'telephone', 'whatsapp', 'email', 'canal_prefere', 'civilite', 'notes', 'google_contact_id'];

    protected $attributes = ['relation' => 'autre', 'canal_prefere' => 'whatsapp'];

    protected static function newFactory(): ContactFactory
    {
        return ContactFactory::new();
    }

    public function initiales(): string
    {
        return collect(explode(' ', $this->nom))->filter()->take(2)->map(fn (string $m) => mb_strtoupper(mb_substr($m, 0, 1)))->join('');
    }
}
