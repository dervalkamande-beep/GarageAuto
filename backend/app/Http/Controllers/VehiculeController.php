<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVehiculeRequest;
use App\Models\Vehicule;
 
use Illuminate\Http\Request;

class VehiculeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $id = $request->user()->id_utilisateur;
        $vehicule = Vehicule::where('id_utilisateur', $id)->where('statut', 'actif')->get();
        
        return response()->json($vehicule, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVehiculeRequest $request)
    {
        $donnees =$request->validate([
            'marque' => 'string|max:30',
            'modele' => 'required|string|max:30',
            'immatriculation' => 'required|string|max:50|unique:vehicules,immatriculation',
            'kilometrage' => 'required|integer',
            'carburant' => 'in:essence,diesel,hybride,electrique,autre',
            'annee_mise_circulation' => 'nullable|integer',
            'id_categorie' => 'nullable|exists:caategories_vehicules,id_categorie'
        ]);
            $request->user()->id_utilisateur;
            $donnees['id_utilisateur'] = $request->user()->id_utilisateur;
        $vehicule = Vehicule::create($donnees);

        return response()->json([
            'message' => 'Vehicule enregistré avec succes',
            'vehicule' => $vehicule,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $donnees = Vehicule::find($id);
        if($donnees)
            {
                return response()->json($donnees, 200);
            }
            else
                {
                    return response()->json([
                        'message' => 'Vehicule introuvable',
                    ], 404);
                }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $donnees = Vehicule::find($id);
        if($donnees)
            {
                $reponse = $donnees->update($request->all());
                if($reponse)
                    {
                        return response()->json([
                            'message' => 'Vehicule modifié avec sucess',
                        ]);
                    } else {
                        return response()->json([
                            'message' => 'Echec de la modifiaction',
                        ]);
                    }
            } else {
                return response()->json([
                    'message' => 'Vehicule introuvable',
                ]);
            }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $donnees = Vehicule::find($id);
        if($donnees)
            {
                $reponse = $donnees->delete();
                if($reponse)
                    {
                        return response()->json([
                            'message' => 'Vehicule supprimé avec sucess',
                        ]);
                    }
                    else{
                        return response()->json([
                            'message' => 'Echec de la suppression du vehicule',
                        ]);
                    }
            }
            else{
                return response()->json([
                    'message' => 'Vehicule introuvable',
                ]);
            }
    }
}
