<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\GestionnaireApiController;
use App\Http\Controllers\Api\MoniteurApiController;
use App\Http\Controllers\Api\StaffApiController;

// Public : connexion
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Protégé : il faut un token (Authorization: Bearer ...)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Liste des cours (séances) : accessible à tous les rôles connectés
    Route::get('/cours', [GestionnaireApiController::class, 'cours']);

    // Espace moniteur : chaque moniteur ne voit que ses propres données
    Route::middleware('role:moniteur')->prefix('moniteur')->group(function () {
        Route::get('/profil', [MoniteurApiController::class, 'profil']);
        Route::get('/cours', [MoniteurApiController::class, 'cours']);
        Route::get('/chevaux', [MoniteurApiController::class, 'chevaux']);
        Route::patch('/reservations/{id}/cheval', [MoniteurApiController::class, 'affecterCheval']);
    });

    // Espace gestionnaire
    Route::middleware('role:gestionnaire')->prefix('gestionnaire')->group(function () {
        Route::get('/cavaliers', [GestionnaireApiController::class, 'cavaliers']);
        Route::post('/cavaliers', [GestionnaireApiController::class, 'storeCavalier']);
        Route::delete('/cavaliers/{id}', [GestionnaireApiController::class, 'destroyCavalier']);

        Route::get('/chevaux', [GestionnaireApiController::class, 'chevaux']);
        Route::patch('/chevaux/{id}/statut', [GestionnaireApiController::class, 'updateStatutCheval']);

        Route::get('/moniteurs', [GestionnaireApiController::class, 'moniteurs']);
        Route::get('/activites', [GestionnaireApiController::class, 'activites']);
        Route::get('/affectations', [GestionnaireApiController::class, 'affectations']);
        Route::post('/affectations', [GestionnaireApiController::class, 'storeAffectation']);

        Route::get('/staff', [StaffApiController::class, 'index']);
        Route::post('/staff', [StaffApiController::class, 'store']);
        Route::patch('/staff/{id}', [StaffApiController::class, 'update']);

        Route::get('/paiements', [GestionnaireApiController::class, 'paiements']);
        Route::patch('/paiements/{id}/valider', [GestionnaireApiController::class, 'validerPaiement']);
    });
});
