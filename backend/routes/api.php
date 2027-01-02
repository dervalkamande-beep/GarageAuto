<?php

use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\VehiculeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServiceController;

use App\Http\Controllers\CategorieVehiculeController;
use App\Http\Controllers\GestionFermetureController;
use App\Http\Controllers\GestionParametreController;
use App\Http\Controllers\GestionRendezVousController;
use App\Http\Controllers\GestionServiceController;
use App\Http\Controllers\GestionVehiculeController;
use App\Http\Controllers\RendezVousController;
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


#--- route propre au client ---#
Route::middleware('role:client')->group( function ()
{
    Route::post('/rendez_vous', [RendezVousController::class, 'store']);
    Route::get('/rendez_vous', [RendezVousController::class, 'index']);
    Route::patch('/rendez_vous/{id}/reponse_proposition', [RendezVousController::class, 'reponseProposition']);
    Route::patch('/rendez_vous/{id}/annulation', [RendezVousController::class, 'annulation']);
});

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

        #--- Routes des services dispo ---#

        Route::post('/gestion/services', [GestionServiceController::class, 'store']);
        Route::put('/gestion/services/{id}', [GestionServiceController::class, 'update']);

        #--- route du parametrage de MECAPILOT ---#

        Route::get('/gestion/parametres', [GestionParametreController::class, 'index']);
        Route::put('/gestion/parametres/{cle}', [GestionParametreController::class, 'update']);

        #--- Route reglages des fermetures exepptionnelles de MECAPILOT ---#

        Route::get('/gestion/fermetures_exceptionnelles', [GestionFermetureController::class, 'index']);
        Route::post('/gestion/fermetures_exceptionnelles', [GestionFermetureController::class, 'store']);
        Route::delete('/gestion/fermetures_exceptionnelles/{id}', [GestionFermetureController::class, 'destroy']);
    });
    Route::middleware('role:gerant,receptionnaire')->group(function () 
        {

            Route::get('/gestion/vehicules', [GestionVehiculeController::class, 'index']);
            Route::post('/gestion/vehicules', [GestionVehiculeController::class, 'store']);
            Route::get('/gestion/rendez_vous', [GestionRendezVousController::class, 'index']);
            Route::patch('/gestion/rendez_vous/{id}/traitement', [GestionRendezVousController::class, 'traitement']);
        });

});


Route::get('/services', [ServiceController::class, 'index']);
