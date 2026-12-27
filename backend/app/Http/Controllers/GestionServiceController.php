<?php

namespace App\Http\Controllers;

use App\Http\Requests\ModifierServiceRequest;
use App\Http\Requests\StoreServiceRequest;
use App\Models\Service;
use Illuminate\Http\Request;

class GestionServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServiceRequest $request)
    {
        $donnees = $request->validate([
            'nom_service' => ['required', 'string', 'max:100', 'unique:services,nom_service'],
            'description' => ['nullable', 'string', 'max:255'],
            'prix_indicatif' => ['required', 'integer', 'min:0'],
            'duree_estimee_min' => ['required', 'integer', 'min:1']
        ]);
        $service = Service::create($donnees);

        return response()->json([
            'message' => 'Service cree avec succes',
            'service' => $service
        ],201);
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
    public function update(ModifierServiceRequest $request, string $id)
    {
        $service = Service::find($id);
        if(!$service)
            {
                return response()->json([
                    'message' => 'Service introuvable',
                ], 404);
            }
            else
                {
                    $reponse = $service->update($request->validated());
                    if(!$reponse)
                        {
                            return response()->json([
                                'message' => 'Echec de la modification!',
                            ]);
                        }
                        else
                        {
                            return response()->json([
                                'message' => 'Modification effectué avec succes',
                                'service' => $reponse
                            ], 201);
                        }            

                }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
