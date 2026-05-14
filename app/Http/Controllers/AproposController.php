<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAproposRequest;
use App\Http\Requests\UpdateAproposRequest;
use App\Models\Apropos;
use Illuminate\Support\Facades\Auth;

class AproposController extends Controller
{
    // Affiche la liste des Apropos
    public function index()
    {
        $apropos = Apropos::with(['creator', 'updater'])->get();
        return view("pages.admin.apropos.liste", compact('apropos'));
    }

    // Enrégistrer une nouvelle Apropos dans la base de donnée .
    public function store(StoreAproposRequest $request)
    {
        $data = $request->validated();

        // PHOTO 1
        if ($request->hasFile('photo1')) {
            $file = $request->file('photo1');
            $name = time().'_1.'.$file->getClientOriginalExtension();
            $file->move(public_path('images'), $name);
            $data['photo1'] = 'images/'.$name;
        }

        // PHOTO 2
        if ($request->hasFile('photo2')) {
            $file = $request->file('photo2');
            $name = time().'_2.'.$file->getClientOriginalExtension();
            $file->move(public_path('images'), $name);
            $data['photo2'] = 'images/'.$name;
        }

        // Utilisateur qui crée
        $data['created_by'] = Auth::id();

        Apropos::create($data);
        return redirect()->route('apropos.liste')->with('success', 'Apropos ajouter avec succés');
    }

    // Modifier une Apropos dans la base de données
    public function update(UpdateAproposRequest $request, Apropos $apropos)
    {
        $data = $request->validated();

        // PHOTO 1
        if ($request->hasFile('photo1')) {
            $file = $request->file('photo1');
            $name = time().'_1.'.$file->getClientOriginalExtension();
            $file->move(public_path('images'), $name);
            $data['photo1'] = 'images/'.$name;
        }

        // PHOTO 2
        if ($request->hasFile('photo2')) {
            $file = $request->file('photo2');
            $name = time().'_2.'.$file->getClientOriginalExtension();
            $file->move(public_path('images'), $name);
            $data['photo2'] = 'images/'.$name;
        }

        // Utilisateur qui modifiée
        $data['updated_by'] = Auth::id();

        $apropos->update($data);
        return redirect()->route('apropos.liste')->with('success', 'Apropos mise à jour avec succés');
    }

    // Désactiver une copétence (Changé l'état à inactif)
    public function destroy(Apropos $apropos)
    {
        $apropos->update(['etat' => 'Inactif']);
        return redirect()->route('apropos.liste')->with('success', 'Désactiver avec succés');
    }

    // Activer une copétence (Changé l'état à actif)
    public function activate(Apropos $apropos)
    {
        $apropos->update(['etat' => 'Actif']);
        return redirect()->route('apropos.liste')->with('success', 'Activer avec succés');
    }
}
