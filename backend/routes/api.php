<?php

use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\VehiculeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategorieVehiculeController;
use App\Http\Controllers\GestionVehiculeController;
use App\Models\CategorieVehicule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
#--- route public ---#

#--- Route du module authentification---#
Route::post('/auth/inscription', [AuthController::class, 'inscription']);
Route::post('/auth/connexion', [AuthController::class, 'connexion']);
Route::get('/categories_vehicules', [CategorieVehiculeController::class, 'index']);


#--- route reserver a tout utilisateru connecte ---#
Route::middleware('auth:sanctum')->group(function () {

    #--- route Vehicule ---#
Route::get('/vehicules', [VehiculeController::class, 'index']);
Route::post('/vehicules', [VehiculeController::class, 'store']);
Route::get('/vehicules/{id}', [VehiculeController::class, 'show']);
Route::put('/vehicules/{id}', [VehiculeController::class, 'update']);
Route::delete('/vehicules/{id}', [VehiculeController::class, 'destroy']);

Route::get('/auth/profil', [AuthController::class, 'profil']);
Route::put('/auth/profil', [AuthController::class, 'ModifierProfil']);
Route::post('/auth/deconnexion', [AuthController::class, 'deconnexion']);

  #---  Route reserver au gerant ---#
Route::middleware('role:gerant')->group(function ()
    {
        #--- route utlisateurs ---#
        Route::get('/utilisateurs', [UtilisateurController::class, 'index']);
        Route::post('/utilisateurs', [UtilisateurController::class, 'store']);
        Route::get('/utilisateurs/{id}', [UtilisateurController::class, 'show']);
        Route::put('/utilisateurs/{id}', [UtilisateurController::class, 'update']);
        Route::delete('/utilisateurs/{id}', [UtilisateurController::class, 'destroy']);

        Route::patch('/utilisateurs/{id}/role', [UtilisateurController::class, 'changerRole']);
        Route::patch('/utilisateurs/{id}/statut', [UtilisateurController::class, 'changerStatut']);
    });
Route::middleware('role:gerant,receptionnaire')->group(function () 
    {

        Route::get('/gestion/vehicules', [GestionVehiculeController::class, 'index']);
        Route::post('/gestion/vehicules', [GestionVehiculeController::class, 'store']);
    });

});


