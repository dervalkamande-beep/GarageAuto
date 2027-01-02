<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFermetureRequest;
use App\Models\FermetureExceptionnelle;
use Illuminate\Http\Request;

class GestionFermetureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fermeture = FermetureExceptionnelle::all()
        ->where('date_fin', '>=', today())
        ->oderBy('date_debut')->get();

        return response()->json([
            'message' => 'Fermeture exceptionelle recuperé avec succes',
            'fermeture' => $fermeture
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFermetureRequest $request)
    {
        $fermeture = $request->validated();
        return response()->json([
            'message' => 'Fermeture ajoutée avec succès',
            'fermeture' => $fermeture
        ], 200);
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
        $fermeture = FermetureExceptionnelle::find($id);
        if(!$fermeture)
            {
                return response()->json([
                    'message' => 'Fermeture inntrouvable'
                ], 404);
            }
        else
            {
                $fermeture->delete();
                return response()->json([
                    'message' => 'Fermeture supprimé avec succès'
                ], 200);
            }
    }
}
