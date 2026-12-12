<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConnexionResquest;
use App\Http\Requests\InscriptionRequest;
use Illuminate\Support\Facades\Hash;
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
    public function connexion(ConnexionResquest $request){
     $donnees = $request->validated();
    // recuperation de l email de l utilisateur
    $utilisateur = Utilisateur::where('email', $donnees['email'])->first();

    // verification de l existence du mot de passe
    if(!$utilisateur || !hash::check($donnees['mot_de_passe'], $utilisateur->mot_de_passe))
        {
            return response()->json([
                'message' => 'identifiants incorrects'
            ], 401);
        }
     // verification du statut du compte
     if($utilisateur->statut !== 'actif')
        {
            return response()->json([
                'message' => 'votre est desactivé'
            ], 403);
        }
    // gerneration du jeton

    $token =$utilisateur->createToken('MECAPILOT')->plainTextToken;
    return response()->json([
        'message' => 'connexion reussi',
        'token' => $token,
        'token_type' => 'Bearer',
        'utilisateur' => $utilisateur
    ], 200);
    }

    public function deconnexion(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'deconnexion reussie'
        ], 200);
    }
}
