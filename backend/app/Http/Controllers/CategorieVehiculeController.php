<?php

namespace App\Http\Controllers;

use App\Models\CategorieVehicule;
use Illuminate\Http\Request;

class CategorieVehiculeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $donnees = CategorieVehicule::select('id_categorie', 'nom_categorie')->get();
        return response()->json($donnees, 200);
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
