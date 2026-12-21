<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UtilisateurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = Utilisateur::all();
        return response()->json($users, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $donnees = $request->validate([
            'nom' =>'required|string|max:100',
            'prenom' =>'required|string|max:100',
            'email' =>'required|email|unique:utilisateurs,email',
            'telephone' => 'required|string|max:30|unique:utilisateurs,telephone',
            'adresse' => 'string|nullable',
            'mot_de_passe' => 'required|string|min:8',
        ]);

        $donnees['mot_de_passe'] = bcrypt($donnees['mot_de_passe']);
        $users = Utilisateur::create($donnees);

        return response()->json([
            'message' => 'Utilisateur cree avec sucess',
            'data' => $users
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $users = Utilisateur::find($id);
        if($users)
            {
                return response()->json($users);
            } else
            {
                return response()->json(['message' => 'Utilisateur introuvable'], 404);
            }

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $users = Utilisateur::find($id);
        if(!$users)
            {
                return response()->json([
                    'message' => 'Utilisateur intouvable',
                ], 404);

            } else {
                 $reponse = $users->update($request->validate([
                    'nom' =>'sometimes|string|max:100',
                    'prenom' =>'sometimes|string|max:100',
                    'email' =>[
                        'sometimes',
                        'email',
                        Rule::unique('utilisateurs', 'email')
                           ->ignore($users->id_utilisateur, 'id_utilisateur'),
                           ],
                    'telephone' => ['sometimes',
                    'string',
                    'max:30',
                     Rule::unique('utilisateurs', 'telephone')
                       ->ignore($users->id_utilisateur, 'id_utilisateur')],
                    'adresse' => 'sometimes|nullable|string'
                ]));
                if($reponse)
                    {
                        return response()->json([
                            'message' => 'Modification de l utilisateur effectué avec succes',
                            'utilisateur' => $users
                        ], 200);
                    } else
                    {
                        return response()->json([
                            'message' => 'Echec de la modificaction de l utilisateur',
                        ], 500);
                    }

            }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $donnees = Utilisateur::find($id);
        if($donnees)
            {
                $reponse = $donnees->delete();
                if($reponse)
                    {
                        return response()->json([
                            'message' => 'Utilisateur supprimé avec sucess',
                        ]);
                    } else {
                        return response()->json([
                            'message' => 'Echec de la suppression',
                        ]);
                    }
            } else {
                return response()->json([
                    'message' => 'Utilisateur introuvable',
                ], 404);
            }
    }
    /**
     * fonction pour changer le role d un utilisateur
     */
    public function changerRole(Request $request, int $id)
    {
            // verifier que l'utilisateur connecté est bien le gerant
            abort_unless($request->user()->role === 'gerant', 403);

            // Valider le nouveau role
            $donnees = $request->validate([
                'role' => 'required|in:client,mecanicien,receptionnaire,gerant',
            ]);

            // rechercher l utilisateur concerner
            $utilisateur = Utilisateur::findOrFail($id);

            //modifier son role
            $utilisateur->role = $donnees['role'];
            $utilisateur->save();

            return response()->json([
                'message' => 'Role modifié avec succes',
                'utilisateur' => $utilisateur
            ], 200);
    }
    /**
     * fonction pour changer de statut
     */
    public function changerStatut(Request $request, int $id)
    {
        abort_unless($request->user()->role === 'gerant', 403);

        $donnees = $request->validate([
            'statut' => 'required|in:actif,inactif',
        ]);

        $utilisateur = Utilisateur::findOrFail($id);

        $utilisateur->statut = $donnees['statut'];
        $utilisateur->save();

        if($utilisateur->statut === 'inactif')
            {
                $utilisateur->tokens()->delete();
            }
            return response()->json([
                'message' => 'Statut modifié qvec succes',
                'utilisateur' => $utilisateur
            ], 200);
    }
}
