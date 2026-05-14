<?php

namespace App\Http\Controllers;

use App\Models\Apropos;
use App\Models\ServiceRea;
use App\Models\User;
use Illuminate\Http\Request;

class InfoUserController extends Controller
{

    // Display a listing of the resource.
    public function index()
    {
        // Recupérer le premier utlilisateur super admin
        $superUser = User::first();

        //Recupérer l'equipes actives
        $equipes = User::where('etat', 'Actif')
        ->where('role', 'Equipe')
        ->orderBy('created_at', 'desc')->get();

        //Recupérer les administrateur actives
        $admines = User::where('etat', 'Actif')
        ->where('role', 'Admin')
        ->orderBy('created_at', 'desc')->get();

        //Recupérer les services actives
        $services = ServiceRea::with('user')
        ->where('etat', 'Actif')
        ->where('type', 'Service')
        ->orderBy('created_at', 'desc')->get();

        //Recupérer les realisations actives
        $realisations = ServiceRea::with('user')
        ->where('etat', 'Actif')
        ->where('type', 'Realisation')
        ->orderBy('created_at', 'desc')->get();

        //Recupérer les apropos
        $apropos = Apropos::with('user')
        ->where('etat', 'Actif')->get();


        return view('welcome', compact(
            'superUser',
            'apropos',
            'equipes',
            'realisations',
            'services',
        ));
    }

    // Enrégistrer une nouvelle Apropos dans la base de donnée .
    // public function store(StoreUserRequest $request)
    // {

    // }

    // // Modifier une Apropos dans la base de données
    // public function update(UpdateUserRequest $request, User $user)
    // {

    // }


}
