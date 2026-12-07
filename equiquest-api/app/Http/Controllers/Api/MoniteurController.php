<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cheval;
use App\Models\Reservation;
use App\Models\Seance;
use Illuminate\Http\Request;

class MoniteurController extends Controller
{
    public function planning(Request $request)
    {
        $seances = Seance::with([
            'activite',
            'reservations' => function ($q) {
                $q->where('statut', 'acceptee')
                  ->with(['cavalier:id,nom,prenom,niveau_galop', 'cheval:id,nom,race']);
            }
        ])
        ->where('moniteur_id', $request->user()->id)
        ->orderBy('date_seance')
        ->orderBy('heure_debut')
        ->get();

        return response()->json($seances);
    }

    public function chevauxDisponiblesPourSeance(int $seanceId)
    {
        $seance = Seance::findOrFail($seanceId);

        // Chevaux déjà occupés sur le même créneau horaire
        $chevauxOccupes = Reservation::whereHas('seance', function ($q) use ($seance) {
            $q->where('date_seance', $seance->date_seance)
              ->where('statut', '!=', 'annulee')
              ->where(function ($timeQuery) use ($seance) {
                  $timeQuery->where('heure_debut', '<', $seance->heure_fin)
                            ->where('heure_fin', '>', $seance->heure_debut);
              });
        })
        ->whereIn('statut', ['en_attente', 'acceptee'])
        ->whereNotNull('cheval_id')
        ->pluck('cheval_id');

        $chevaux = Cheval::where('statut', 'disponible')
            ->whereNotIn('id', $chevauxOccupes)
            ->get();

        return response()->json($chevaux);
    }

    public function attribuerCheval(Request $request, int $reservationId)
    {
        $data = $request->validate([
            'cheval_id' => 'required|exists:chevaux,id',
        ]);

        $reservation = Reservation::with('seance')->findOrFail($reservationId);
        $cheval = Cheval::findOrFail($data['cheval_id']);

        if ($cheval->statut !== 'disponible') {
            return response()->json(['message' => 'Ce cheval n’est pas disponible (au repos ou blessé).'], 422);
        }

        // Vérifier le non-chevauchement horaire du cheval
        $conflit = Reservation::where('cheval_id', $cheval->id)
            ->where('id', '!=', $reservation->id)
            ->whereIn('statut', ['en_attente', 'acceptee'])
            ->whereHas('seance', function ($q) use ($reservation) {
                $q->where('date_seance', $reservation->seance->date_seance)
                  ->where('statut', '!=', 'annulee')
                  ->where('heure_debut', '<', $reservation->seance->heure_fin)
                  ->where('heure_fin', '>', $reservation->seance->heure_debut);
            })->exists();

        if ($conflit) {
            return response()->json(['message' => 'Ce cheval est déjà attribué sur ce créneau horaire.'], 422);
        }

        $reservation->update(['cheval_id' => $cheval->id]);

        return response()->json([
            'message' => 'Cheval attribué avec succès.',
            'reservation' => $reservation->load(['cavalier', 'cheval']),
        ]);
    }
}
