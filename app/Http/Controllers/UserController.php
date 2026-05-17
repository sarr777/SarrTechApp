<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreChangePasswordGroupRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Mail\SendUserPasswordMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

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

        // Génération mot de passe
        $password = Str::random(8);

        // Password hashé
        $data['password'] = Hash::make($password);

        // Utilisateur qui crée
        $data['created_by'] = Auth::id();

        // Création utilisateur
        $user = User::create($data);

        if ($user->role == 'Admin') {
            // Envoi email
            Mail::to($user->email)->send(
                new SendUserPasswordMail($user, $password)
            );
        }

        return redirect()->route('users.liste')
            ->with('success', 'Utilisateur ajouté avec succès');
    }

    public function changePassword(StoreChangePasswordGroupRequest $request)
    {
        $data = $request->validated();

        $user = User::find(Auth::id());

        // Vérifier ancien mot de passe
        if (!Hash::check($data['current_password'], $user->password)) {

            return redirect()->route('users.liste')
                ->with('error', 'Ancien mot de passe incorrect.');
        }

        // Mise à jour du mot de passe
        $user->password = Hash::make($data['password']);

        $user->save();

        Mail::to($user->email)->send(
            new SendUserPasswordMail($user, $data['password'])
        );
        // Email si Admin
        if ($user->role == 'Admin') {

        }

        return redirect()->route('users.liste')
            ->with('success', 'Mot de passe modifié avec succès.');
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

        // $user = User::findOrFail($user);

        // Empêcher modification de l'état du premier utilisateur
        if ($user->id == 1) {

            $request->merge([
                'etat' => $user->etat
            ]);
            return redirect()->route('users.liste')->with('error', 'Impossible de supprimer le super administrateur.');
        }

        $user->update($data);
        return redirect()->route('users.liste')->with('success', 'Utilisateur mise à jour avec succés');
    }

    // Désactiver une copétence (Changé l'état à inactif)
    public function destroy(User $user)
    {
        // Bloquer suppression du premier utilisateur
        if ($user->id == 1) {

            return redirect()->route('users.liste')
                ->with('error', 'Impossible de supprimer le super administrateur.');
        }

        $user->update([
            'etat' => 'Inactif'
        ]);

        return redirect()->route('users.liste')
            ->with('success', 'Utilisateur désactivé avec succès.');
    }

    // Activer une copétence (Changé l'état à actif)
    public function activate(User $user)
    {
        $user->update(['etat' => 'Actif']);
        return redirect()->route('users.liste')->with('success', 'Activer avec succés');
    }
}
