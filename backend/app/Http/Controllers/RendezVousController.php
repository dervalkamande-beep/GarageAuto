<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnnulationRendezVousRequest;
use App\Http\Requests\ReponsePropositionRequest;
use App\Http\Requests\StoreRendezVousRequest;
use App\Models\RendezVous;
use App\Models\Service;
use App\Models\Vehicule;
use Illuminate\Http\Request;

class RendezVousController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $id = $request->user()->id_utilisateur;
        $rdv = RendezVous::where('id_utilisateur', $id)
        ->select('id_rendez_vous', 'id_vehicule', 'id_service', 'description_probleme', 'date_souhaitee', 'date_proposee', 'statut')
        ->orderBy('date_souhaitee', 'desc')->get();

        return response()->json($rdv, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRendezVousRequest $request)
    {
        $vehicule = Vehicule::find($request->id_vehicule);
        if(!$vehicule)
            {
                return response()->json([
                    'message' => 'Vehicule introuvable',
                ], 404);
            }
            if($vehicule->id_utilisateur !== $request->user()->id_utilisateur)
                {
                    return response()->json([
                        'message' => 'Acces interdit'
                    ], 403);
                }
            if($vehicule->statut !== 'actif')
                {
                    return response()->json([
                        'message' => 'Ce vehicule est archivé'
                    ], 422);
                }
            if($request->filled('id_service') && !Service::where('id_service', $request->id_service)->where('actif', true)->exists())
                {
                    return response()->json([
                        'message' => 'Ce service n\'est plus disponible'
                    ], 422);
                }
            $rdv = RendezVous::create(array_merge($request->validated(), [
                'id_utilisateur' => $request->user()->id_utilisateur,
                'statut' => 'en attente'
            ]));
            return response()->json([
                'message' => 'Demande de rendez-vous créee avec succès',
                'rendez_vous' => $rdv
            ] ,201);
    }

    public function reponseProposition(ReponsePropositionRequest $request, String $id)
    {
        $rdv =RendezVous::find($id);
        if(!$rdv)
            {
                return response()->json([
                    'message' => 'Rendez-vous introuvable'
                ], 404);
            }
        if($rdv->id_utilisateur !== $request->user()->id_utilisateur)
                {
                    return response()->json([
                        'message' => 'Acces interdit'
                    ], 403);
                }
        if($rdv->statut !== 'propose')
            {
                return response()->json([
                    'message' => 'Aucune proposition en attente'
                ], 422);
            }
        if($request->reponse === 'accepter')
            {
                $rdv->update(['statut' => 'confirme']);

                return response()->json([
                    'message' => 'Rendez-vous confirmer avec succès'
                ], 200);
            }
        if($request->reponse === 'refuser')
            {
                $rdv->update(['statut' => 'annule']);

                return response()->json([
                    'message' => 'Proposition refusée, le rendez-vous a été annulé'
                ], 200);
            }
    }

    public function annulation(AnnulationRendezVousRequest $request, string $id)
    {
        $rdv = RendezVous::find($id);
        if(!$rdv)
            {
                return response()->json([
                    'message' => 'Rendez-vous introuvable'
                ], 404);
            }
        if($rdv->id_utilisateur !== $request->user()->id_utilisateur)
            {
                return response()->json([
                    'message' => 'Acces interdit'
                ], 403);
            }
        if(in_array($rdv->statut, ['en attente', 'confirme', 'propose']))
            {
                $rdv->update([
                    'statut' => 'annule',
                    'motif_decision' => $request->motif_decision
                    ]);

                return response()->json([
                    'message' => 'Rendez-vous annulé avec succès',
                    'rendez_vous' => $rdv
                ], 200);
            }
        else
        {
            return response()->json([
                'message' => 'Ce rendez-vous ne peut etre annulé'
            ], 422);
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

