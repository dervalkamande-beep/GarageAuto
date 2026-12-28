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
            'adresse' => $donnees['adresse'],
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
                'message' => 'votre comte est desactivé'
            ], 403);
        }
    // gerneration du jeton

    $token =$utilisateur->createToken('MECAPILOT')->plainTextToken;
    return response()->json([
        'message' => 'connexion reussie',
        'token' => $token,
        'token_type' => 'Bearer',
        'utilisateur' => $utilisateur->only(['nom' ,'prenom', 'telephone', 'adresse', 'langue', 'photo_chemin', 'preference_notification'])
    ], 200);
    }

    public function deconnexion(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'deconnexion reussie'
        ], 200);
    }
    public function profil(Request $request)
    {
        $utilisateur = $request->user();
        return response()->json([
            'utilisateur' => $utilisateur->only(['nom' ,'prenom', 'role', 'telephone', 'adresse', 'langue', 'photo_chemin', 'preference_notification'])
        ], 200);
    }
    public function ModifierProfil(Request $request)
    {
        $utilisateur = $request->user();
        $donnees = $request->validate([

            'nom' =>'sometimes|string|max:100',
            'prenom' =>'sometimes|string|max:100',
            'telephone' =>'sometimes|string|max:30',
            'adresse' =>'sometimes|nullable|max:255|string',
            'langue' =>'sometimes|in:fr,en',
            'photo_chemin' =>'sometimes|string|nullable',
            'preference_notification' =>'sometimes|nullable|array'
        ]);
        if(empty($donnees))
            {
                return response()->json([
                    'message' => 'Aucune donnée a modifier'
                ] ,422);
            } else {
                $utilisateur->update($donnees);
                return response()->json([
                    'message' => 'Profil modifié avec succes',
                    'utilisateur' => $utilisateur->only(['nom' ,'prenom', 'role', 'telephone', 'adresse', 'langue', 'photo_chemin', 'preference_notification'])
                ] ,200);
            }

    }
}
