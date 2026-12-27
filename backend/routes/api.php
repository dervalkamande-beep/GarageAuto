<?php

use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\VehiculeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


#--- route utlisateurs ---#
Route::get('/utilisateurs', [UtilisateurController::class, 'index']);
Route::post('/utilisateurs', [UtilisateurController::class, 'store']);
Route::get('/utilisateurs/{id}', [UtilisateurController::class, 'show']);
Route::put('/utilisateurs/{id}', [UtilisateurController::class, 'update']);
Route::delete('/utilisateurs/{id}', [UtilisateurController::class, 'destroy']);



Route::middleware('auth:sanctum')->group(function () {

    #--- route Vehicule ---#
Route::get('/vehicules', [VehiculeController::class, 'index']);
Route::post('/vehicules', [VehiculeController::class, 'store']);
Route::get('/vehicules/{id}', [VehiculeController::class, 'show']);
Route::put('/vehicules/{id}', [VehiculeController::class, 'update']);
Route::delete('/vehicules/{id}', [VehiculeController::class, 'destroy']);
});

#--- Route du module authentification---#
Route::post('/auth/inscription', [AuthController::class, 'inscription']);


Route::get('/services', [ServiceController::class, 'index']);
