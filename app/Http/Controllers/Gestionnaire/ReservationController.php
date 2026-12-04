<?php

namespace App\Http\Controllers\Gestionnaire;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function accepter($id)
    {
        $reservation = Reservation::with('seance')->findOrFail($id);

        if ($reservation->seance) {
            $acceptees = Reservation::where('id_seance', $reservation->id_seance)
                ->where('statut', 'acceptee')
                ->count();

            if ($acceptees >= $reservation->seance->capacite_max) {
                return redirect()->route('gestionnaire.dashboard')
                    ->with('error', 'Impossible d’accepter : cette séance est déjà complète.');
            }
        }

        $reservation->update(['statut' => 'acceptee']);

        return redirect()->route('gestionnaire.dashboard')
            ->with('success', 'Réservation acceptée avec succès.');
    }

    public function refuser($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->update(['statut' => 'refusee']);

        return redirect()->route('gestionnaire.dashboard')
            ->with('success', 'Réservation refusée.');
    }

    public function annuler($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->update(['statut' => 'annulee']);

        return redirect()->route('gestionnaire.dashboard')
            ->with('success', 'Réservation annulée.');
    }
}