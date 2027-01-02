<?php

namespace App\Http\Controllers;

use App\Http\Requests\ModifierParametreRequest;
use App\Models\Parametre;
use Illuminate\Http\Request;

class GestionParametreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $parametre = Parametre::select('cle', 'valeur_reglage', 'description')
        ->orderBy('cle')
        ->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    public function update(ModifierParametreRequest $request, string $cle)
    {
        $parametre =Parametre::where('cle', $cle)->first();
        if(!$parametre)
            {
                return response()->json([
                    'message' => 'Parametre introuvable'
                ], 404);
            }
            $cleNumeriques = ['taux_tva', 'delais_devis_jours', 'delai_annulation_heure'];

            if(in_array($cle, $cleNumeriques) && (!is_numeric($request->valeur_reglage) || $request->valeur_reglage < 0))
                {
                    return response()->json([
                        'message' => 'la valeur doit etre un nombre positif'
                    ], 422);
                }



            $parametre->update($request->validated());
            return response()->json([
                'message' => 'Parametre modifié avec succès',
                'parametre' => $parametre
            ], 200);
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
