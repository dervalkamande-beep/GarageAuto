<?php

namespace App\Http\Controllers;

use App\Http\Requests\InscriptionRequest;
use App\Models\Utilisateur;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function inscription(InscriptionRequest $request)
    {
        $donnees = $request->validated();
        $users = Utilisateur::create([

            'nom' => $donnees['nom'],
            'prenom' => $donnees['prenom'],
            'email' => $donnees['email'],
            'telephone' => $donnees['telephone'],
            'mot_de_passe' => $donnees['mot_de_passe'],
            'role' => 'client'
        ]);
        return response()->json([
            'message' => 'Compte utilisateur cree avec succes',
            'utilisateur' => $users,
        ], 201);
    }
}
