<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Affiche la liste des Contacts
    public function index()
    {
        $contacts = Contact::get();
        return view("pages.admin.contact.liste", compact('contacts'));
    }

    // Enrégistrer une nouvelle Contact dans la base de donnée .
    public function store(StoreContactRequest $request)
    {
        $data = $request->validated();
        Contact::create($data);
        return redirect()->route('vitrine')->with('success', 'Contact ajouter avec succés');
    }


    // Modifier une Contact dans la base de données
    public function update(UpdateContactRequest $request, Contact $contact)
    {
        $data = $request->validated();
        $contact->update($data);
        return redirect()->route('contacts.liste')->with('success', 'Contact mise à jour avec succés');
    }

    // Désactiver une compétence (Changé l'état à inactif)
    public function destroy(Contact $contact)
    {
        $contact->update(['etat' => 'Inactif']);
        return redirect()->route('contacts.liste')->with('success', 'Désactiver avec succés');
    }

    // Activer une compétence (Changé l'état à actif)
    public function activate(Contact $contact)
    {
        $contact->update(['etat' => 'Actif']);
        return redirect()->route('contacts.liste')->with('success', 'Activer avec succés');
    }
}
