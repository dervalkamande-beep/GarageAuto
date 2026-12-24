<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGestionVehiculeRequest;
use App\Models\Utilisateur;
use App\Models\Vehicule;
use Illuminate\Http\Request;

class GestionVehiculeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $vehicules = Vehicule::with('proprietaire');
        $statut = $request->filled('statut');
        if($statut)
            {
                $vehicules->where('statut', $request->statut);
            }
        
        
        $terme = $request->recherche;
        if($request->filled('recherche'))
            {
                $vehicules->where(function ($q) use ($terme) 
                {
                    $q->where('immatriculation', 'ilike', "%{$terme}%")
                    ->orWhereHas('proprietaire', function ($c) use ($terme) 
                    {
                        $c->where('nom', 'ilike', "%{$terme}%")
                        ->orwhere('prenom', 'ilike', "%{$terme}%")
                        ->orwhere('telephone', 'ilike', "%{$terme}%");
                    });
                });
            }
            $resultat = $vehicules->get();

        return response()->json($resultat, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGestionVehiculeRequest $request)
    {
        $user = Utilisateur::find($request->id_utilisateur);
        if(!$user)
            {
                return response()->json([
                    'message' => 'Client introuvable'
                ], 404);
            }
            else
                {
                    if($user->role === 'client')
                        {
                            $vehicule = Vehicule::create(array_merge($request->validated(), [
                                'statut' => 'actif',
                                'enregistrer_par' => $request->user()->id_utilisateur,
                            ]));
                            return response()->json([
                                'message' => 'Vehicule enregistré avec succès',
                                'vehicule' => $vehicule
                            ], 201);
                             
                        }
                        else
                            {
                                return response()->json([
                                    'message' => 'Cet utilisateur n\'est pas un client'
                                ], 422);
                            }
                }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
