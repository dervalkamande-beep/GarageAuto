<?php

namespace App\Http\Controllers;

use App\Http\Requests\ModifierVehiculeRequest;
use Illuminate\Support\Facades\Gate;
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
            'id_categorie' => 'nullable|exists:categories_vehicules,id_categorie'
        ]);
            $request->user()->id_utilisateur;
            $donnees['id_utilisateur'] = $request->user()->id_utilisateur;
        $vehicule = Vehicule::create($donnees);

        return response()->json([
            'message' => 'Vehicule enregistré avec succès',
            'vehicule' => $vehicule,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $vehicule = Vehicule::find($id);
        if($vehicule)
            {
                Gate::authorize('view', $vehicule);
                return response()->json([
                    'message' => 'vehicule recuperé avec succès',
                    'vehicule' => $vehicule
                ], 200);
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
     public function update(ModifierVehiculeRequest $request, string $id)
    {
        $donnees = Vehicule::find($id);
        if(!$donnees)
            {
                return response()->json([
                    'message' => 'Vehicule introuvable',
                ], 404);
               
            } else {
                Gate::authorize('update', $donnees);
                if($request->kilometrage < $donnees->kilometrage)
                    {
                        return response()->json([
                            'message' => 'Le kilometrage ne peut pas diminuer'
                        ], 422);
                    }
                 $vehicule = $donnees->update($request->validated());
                
                 return response()->json([
                    'message' => 'Vehicule modifié avec succès',
                    'vehicule' => $vehicule
                 ], 200);
            }
            
    }
           
   

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $donnees = Vehicule::find($id);
        if(!$donnees)
            {
                return response()->json([
                    'message' => 'Vehicule introuvable',
                ], 404);
            }
            else{
                 Gate::authorize('delete', $donnees);

                 if($donnees->statut === 'archive')
                    {
                        return response()->json([
                            'message' => 'Vehicule deja archivé'
                        ], 422);
                    }

                $donnees->update(['statut' => 'archive']);
                return response()->json([
                    'message' => 'Vehicule archivé avec succès',
                    'vehicule' => $donnees 
                ], 200);
            }
    }
}
