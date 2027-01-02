<?php

namespace App\Http\Controllers;

use App\Http\Requests\TraitementRendezVousRequest;
use App\Models\RendezVous;
use Illuminate\Http\Request;

class GestionRendezVousController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $rdv = RendezVous::query();
        if($request->filled('statut'))
            {
                $rdv->where('statut', $request->statut);
            }
        if($request->filled('date_souhaitee'))
            {
                $rdv->whereDate('date_souhaitee', $request->date_souhaitee);
            }

        $resultats = $rdv->orderBy('date_souhaitee', 'asc')->get();

        return response()->json($resultats, 200);
    }

    public function traitement(TraitementRendezVousRequest $request, string $id)
    {
        $rdv = RendezVous::find($id);
        if(!$rdv)
            {
                return response()->json([
                    'message' => 'Rendez-vous introuvable'
                ], 404);
            }
        if($rdv->statut !== 'en attente')
            {
                return response()->json([
                    'message' => 'Ce rendez-vous est deja traité'
                ], 422);
            }
        if($request->action === 'confirmer')
            {
                $rdv->update(['statut' => 'confirme']);
            }
        elseif($request->action === 'proposer')
        {
            $rdv->update([
                'statut' => 'propose',
                'date_proposee' => $request->date_proposee,
                ]);
        }
        else
        {
            $rdv->update(['statut' => 'refuse']);
        }
        return response()->json([
            'message' => 'Rendez-vous traité avec succès',
            'rendez_vous' => $rdv
        ], 200);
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
