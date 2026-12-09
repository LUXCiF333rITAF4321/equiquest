<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Gestionnaire\DashboardController;
use App\Http\Controllers\Gestionnaire\ReservationController;
use App\Http\Controllers\Gestionnaire\CavalierController;
use App\Http\Controllers\Gestionnaire\ChevalController;
use App\Http\Controllers\Gestionnaire\ActiviteController;
use App\Http\Controllers\Gestionnaire\SeanceController;
use App\Http\Controllers\Gestionnaire\PaiementController;
use App\Http\Controllers\Gestionnaire\MoniteurController;

Route::get('/', function () {
    return view('welcome');
});

// Connexion
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Inscription Cavalier
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

// Déconnexion
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'gestionnaire'])->group(function () {
    Route::get('/gestionnaire/dashboard', [DashboardController::class, 'index'])->name('gestionnaire.dashboard');

    // Réservations
    Route::post('/gestionnaire/reservations/{id}/accepter', [ReservationController::class, 'accepter'])->name('gestionnaire.reservations.accepter');
    Route::post('/gestionnaire/reservations/{id}/refuser', [ReservationController::class, 'refuser'])->name('gestionnaire.reservations.refuser');
    Route::post('/gestionnaire/reservations/{id}/annuler', [ReservationController::class, 'annuler'])->name('gestionnaire.reservations.annuler');

    // Cavaliers
    Route::post('/gestionnaire/cavaliers', [CavalierController::class, 'store'])->name('gestionnaire.cavaliers.store');
    Route::get('/gestionnaire/cavaliers/{id}/edit', [CavalierController::class, 'edit'])->name('gestionnaire.cavaliers.edit');
    Route::put('/gestionnaire/cavaliers/{id}', [CavalierController::class, 'update'])->name('gestionnaire.cavaliers.update');
    Route::delete('/gestionnaire/cavaliers/{id}', [CavalierController::class, 'destroy'])->name('gestionnaire.cavaliers.destroy');

    // Chevaux
    Route::post('/gestionnaire/chevaux', [ChevalController::class, 'store'])->name('gestionnaire.chevaux.store');
    Route::patch('/gestionnaire/chevaux/{id}/statut', [ChevalController::class, 'updateStatut'])->name('gestionnaire.chevaux.statut');
    Route::delete('/gestionnaire/chevaux/{id}', [ChevalController::class, 'destroy'])->name('gestionnaire.chevaux.destroy');

    // Activités
    Route::post('/gestionnaire/activites', [ActiviteController::class, 'store'])->name('gestionnaire.activites.store');
    Route::delete('/gestionnaire/activites/{id}', [ActiviteController::class, 'destroy'])->name('gestionnaire.activites.destroy');

    // Séances
    Route::post('/gestionnaire/seances', [SeanceController::class, 'store'])->name('gestionnaire.seances.store');
    Route::patch('/gestionnaire/seances/{id}/statut', [SeanceController::class, 'updateStatut'])->name('gestionnaire.seances.statut');
    Route::delete('/gestionnaire/seances/{id}', [SeanceController::class, 'destroy'])->name('gestionnaire.seances.destroy');

    // Paiements
    Route::post('/gestionnaire/paiements', [PaiementController::class, 'store'])->name('gestionnaire.paiements.store');
    Route::patch('/gestionnaire/paiements/{id}/statut', [PaiementController::class, 'updateStatut'])->name('gestionnaire.paiements.statut');
    Route::delete('/gestionnaire/paiements/{id}', [PaiementController::class, 'destroy'])->name('gestionnaire.paiements.destroy');


    // Moniteurs
    Route::post('/gestionnaire/moniteurs', [MoniteurController::class, 'store'])->name('gestionnaire.moniteurs.store');
    Route::delete('/gestionnaire/moniteurs/{id}', [MoniteurController::class, 'destroy'])->name('gestionnaire.moniteurs.destroy');
});