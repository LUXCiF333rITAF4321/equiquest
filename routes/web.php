<?php

use App\Http\Controllers\AffectationController;
use App\Http\Controllers\CavalierController;
use App\Http\Controllers\ChevalController;
use App\Http\Controllers\MoniteurController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\SeanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('chevaux', ChevalController::class)->parameters([
    'chevaux' => 'cheval',
]);

Route::resource('cavaliers', CavalierController::class);
Route::resource('moniteurs', MoniteurController::class);
Route::resource('seances', SeanceController::class);
Route::resource('reservations', ReservationController::class);
Route::resource('affectations', AffectationController::class);
Route::resource('paiements', PaiementController::class);