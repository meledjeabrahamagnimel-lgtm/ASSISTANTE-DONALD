<?php

namespace Modules\Contacts\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Contacts\Models\Contact;
use Modules\Core\Models\AuditLog;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $recherche = trim((string) $request->query('q'));
        $relation = $request->query('relation');

        return view('contacts::pages.index', [
            'contacts' => Contact::query()
                ->when($recherche, fn ($q) => $q->where(fn ($q2) => $q2->where('nom', 'like', "%{$recherche}%")->orWhere('email', 'like', "%{$recherche}%")->orWhere('telephone', 'like', "%{$recherche}%")))
                ->when(array_key_exists((string) $relation, Contact::RELATIONS), fn ($q) => $q->where('relation', $relation))
                ->orderBy('nom')->paginate(40)->withQueryString(),
            'recherche' => $recherche,
            'relation' => $relation,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $contact = Contact::query()->create($this->valider($request));
        AuditLog::noter('contact.cree', $contact);

        return back()->with('succes', "{$contact->nom} ajouté.");
    }

    public function update(Request $request, Contact $contact): RedirectResponse
    {
        $contact->update($this->valider($request));

        return back()->with('succes', 'Contact mis à jour.');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $contact->delete();

        return back()->with('succes', 'Contact retiré.');
    }

    /**
     * @return array<string, mixed>
     */
    private function valider(Request $request): array
    {
        return $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'relation' => ['required', Rule::in(array_keys(Contact::RELATIONS))],
            'civilite' => ['nullable', 'string', 'max:30'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'canal_prefere' => ['required', Rule::in(array_keys(Contact::CANAUX))],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
