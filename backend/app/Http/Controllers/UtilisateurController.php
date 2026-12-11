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
}
