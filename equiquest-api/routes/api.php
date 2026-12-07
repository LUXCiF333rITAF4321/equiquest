<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CavalierController;
use App\Http\Controllers\Api\GestionnaireController;
use App\Http\Controllers\Api\MoniteurController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

// --- Routes Publiques (Authentification & Catalogue) ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::get('/seances', [CavalierController::class, 'listeSeances']);

// --- Routes Protégées (Sanctum) ---
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Espace Cavalier
    Route::middleware(CheckRole::class . ':Cavalier')->prefix('cavalier')->group(function () {
        Route::post('/reservations', [CavalierController::class, 'reserver']);
        Route::get('/mes-reservations', [CavalierController::class, 'mesReservations']);
        Route::delete('/reservations/{id}', [CavalierController::class, 'annulerReservation']);
    });

    // Espace Moniteur
    Route::middleware(CheckRole::class . ':Moniteur,Gestionnaire')->prefix('moniteur')->group(function () {
        Route::get('/planning', [MoniteurController::class, 'planning']);
        Route::get('/seances/{seanceId}/chevaux-disponibles', [MoniteurController::class, 'chevauxDisponiblesPourSeance']);
        Route::post('/reservations/{reservationId}/attribuer-cheval', [MoniteurController::class, 'attribuerCheval']);
    });

    // Espace Gestionnaire
    Route::middleware(CheckRole::class . ':Gestionnaire')->prefix('gestionnaire')->group(function () {
        Route::get('/dashboard/kpi', [GestionnaireController::class, 'kpi']);
        Route::patch('/reservations/{id}/traiter', [GestionnaireController::class, 'traiterReservation']);
        Route::post('/paiements', [GestionnaireController::class, 'enregistrerPaiement']);

        // Séances
        Route::post('/seances', [GestionnaireController::class, 'storeSeance']);

        // Chevaux
        Route::get('/chevaux', [GestionnaireController::class, 'indexChevaux']);
        Route::post('/chevaux', [GestionnaireController::class, 'storeCheval']);
        Route::patch('/chevaux/{id}/desactiver', [GestionnaireController::class, 'desactiverCheval']);

        // Utilisateurs
        Route::get('/utilisateurs', [GestionnaireController::class, 'indexUsers']);
        Route::post('/utilisateurs', [GestionnaireController::class, 'storeUser']);
        Route::patch('/utilisateurs/{id}/desactiver', [GestionnaireController::class, 'desactiverUser']);

        // Activités
        Route::get('/activites', [GestionnaireController::class, 'indexActivites']);
        Route::post('/activites', [GestionnaireController::class, 'storeActivite']);
    });
});
