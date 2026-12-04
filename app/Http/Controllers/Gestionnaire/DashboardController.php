<?php

namespace App\Http\Controllers\Gestionnaire;

use App\Http\Controllers\Controller;
use App\Models\Activite;
use App\Models\Cavalier;
use App\Models\Cheval;
use App\Models\Paiement;
use App\Models\Reservation;
use App\Models\Seance;

class DashboardController extends Controller
{
    public function index()
    {
        $nbCavaliers = Cavalier::count();
        $nbChevauxDisponibles = Cheval::where('statut', 'disponible')->count();

        $reservationsAcceptees = Reservation::where('statut', 'acceptee')->count();
        $placesTotales = Seance::sum('capacite_max');
        $tauxRemplissage = $placesTotales > 0 
            ? round(($reservationsAcceptees / $placesTotales) * 100) 
            : 0;

        $totalEncaisse = Paiement::where('statut', 'valide')->sum('montant');

        $reservations = Reservation::with(['cavalier.utilisateur', 'seance.activite', 'cheval'])
            ->orderBy('date_demande', 'desc')
            ->get();

        $cavaliers = Cavalier::with('utilisateur')->get();
        $chevaux = Cheval::all();
        $activites = Activite::withCount('seances')->get();

        return view('gestionnaire.dashboard', compact(
            'nbCavaliers',
            'nbChevauxDisponibles',
            'tauxRemplissage',
            'totalEncaisse',
            'reservations',
            'cavaliers',
            'chevaux',
            'activites'
        ));
    }
}