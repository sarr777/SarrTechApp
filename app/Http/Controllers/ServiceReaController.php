<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceReaRequest;
use App\Http\Requests\UpdateServiceReaRequest;
use App\Models\ServiceRea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceReaController extends Controller 
{
    // Affiche la liste des ServiceRea
    public function index()
    {
        $serviceReas = ServiceRea::with(['creator', 'updater'])->get();
        return view("pages.admin.serviceRea.liste", compact('serviceReas'));
    }

    // Enrégistrer une nouvelle realisation ou service dans la base de donnée .
    public function store(StoreServiceReaRequest $request)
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

        ServiceRea::create($data);
        return redirect()->route('serviceReas.liste')->with('success', 'Service ou Realisation ajouter avec succés');
    }

    // Modifier une realisation ou service dans la base de données
    public function update(UpdateServiceReaRequest $request, ServiceRea $serviceRea)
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

        $serviceRea->update($data);
        return redirect()->route('serviceReas.liste')->with('success', 'Service ou Realisation mise à jour avec succés');
    }

    // Désactiver une copétence (Changé l'état à inactif)
    public function destroy(ServiceRea $serviceRea)
    {
        $serviceRea->update(['etat' => 'Inactif']);
        return redirect()->route('serviceReas.liste')->with('success', 'Désactiver avec succés');
    }

    // Activer une copétence (Changé l'état à actif)
    public function activate(ServiceRea $serviceRea)
    {
        $serviceRea->update(['etat' => 'Actif']);
        return redirect()->route('serviceReas.liste')->with('success', 'Activer avec succés');
    }
}
