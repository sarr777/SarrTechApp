<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // Affiche la liste des User
    public function index()
    {
        // Recupérer toutes les utlilisateur
        $users = User::with(['creator', 'updater'])->get();
        return view("pages.admin.user.liste", compact('users'));
    }

    // Enrégistrer une nouvelle Apropos dans la base de donnée .
    public function store(StoreUserRequest $request)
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

        User::create($data);
        return redirect()->route('users.liste')->with('success', 'Utilisateur ajouter avec succés');
    }

    // Modifier une Apropos dans la base de données
    public function update(UpdateUserRequest $request, User $user)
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

        $user->update($data);
        return redirect()->route('users.liste')->with('success', 'Utilisateur mise à jour avec succés');
    }

    // Désactiver une copétence (Changé l'état à inactif)
    public function destroy(User $user)
    {
        $user->update(['etat' => 'Inactif']);
        return redirect()->route('users.liste')->with('success', 'Désactiver avec succés');
    }

    // Activer une copétence (Changé l'état à actif)
    public function activate(User $user)
    {
        $user->update(['etat' => 'Actif']);
        return redirect()->route('users.liste')->with('success', 'Activer avec succés');
    }
}
