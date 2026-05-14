<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNewsletterRequest;
use App\Http\Requests\UpdateNewsletterRequest;
use App\Models\Newsletter;

class NewsletterController extends Controller
{
    // Affiche la liste des newsletter
    public function index()
    {
        $newsletters = Newsletter::get();
        return view("pages.admin.newsletter.liste", compact('newsletters'));
    }

    // Enrégistrer une nouvelle newsletter dans la base de donnée .
    public function store(StoreNewsletterRequest $request)
    {
        $data = $request->validated();
        Newsletter::create($data);
        return redirect()->route('vitrine')->with('success', 'newsletter ajouter avec succés');
    }


    // Modifier une Contact dans la base de données
    // public function update(UpdateNewsletterRequest $request, Newsletter $contact)
    // {
    //     $data = $request->validated();
    //     $contact->update($data);
    //     return redirect()->route('contacts.liste')->with('success', 'Contact mise à jour avec succés');
    // }

    // Désactiver un newsletter (Changé l'état à inactif)
    public function destroy(Newsletter $newsletter)
    {
        $newsletter->update(['etat' => 'Inactif']);
        return redirect()->route('newsletters.liste')->with('success', 'Désactiver avec succés');
    }

    // Activer un newsletter (Changé l'état à actif)
    public function activate(Newsletter $newsletter)
    {
        $newsletter->update(['etat' => 'Actif']);
        return redirect()->route('newsletters.liste')->with('success', 'Activer avec succés');
    }
}
