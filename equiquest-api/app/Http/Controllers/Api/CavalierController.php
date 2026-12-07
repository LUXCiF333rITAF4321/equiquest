<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Seance;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CavalierController extends Controller
{
    public function listeSeances(Request $request)
    {
        $query = Seance::with(['activite', 'moniteur:id,nom,prenom'])
            ->where('statut', 'planifiee')
            ->whereDate('date_seance', '>=', Carbon::today());

        if ($request->filled('niveau')) {
            $query->where('niveau_requis', $request->niveau);
        }

        return response()->json($query->orderBy('date_seance')->orderBy('heure_debut')->get());
    }

    public function reserver(Request $request)
    {
        $data = $request->validate([
            'seance_id' => 'required|exists:seances,id',
        ]);

        $seance = Seance::findOrFail($data['seance_id']);

        if ($seance->statut !== 'planifiee' || Carbon::parse($seance->date_seance)->isPast()) {
            return response()->json(['message' => 'Cette séance n’est plus disponible.'], 422);
        }

        if ($seance->places_restantes <= 0) {
            return response()->json(['message' => 'Aucune place restante pour cette séance.'], 422);
        }

        $dejaInscrit = Reservation::where('cavalier_id', $request->user()->id)
            ->where('seance_id', $seance->id)
            ->whereIn('statut', ['en_attente', 'acceptee'])
            ->exists();

        if ($dejaInscrit) {
            return response()->json(['message' => 'Vous avez déjà une réservation active sur cette séance.'], 422);
        }

        $reservation = Reservation::create([
            'cavalier_id' => $request->user()->id,
            'seance_id' => $seance->id,
            'statut' => 'en_attente',
        ]);

        return response()->json([
            'message' => 'Demande de réservation enregistrée (en attente de validation).',
            'reservation' => $reservation->load('seance.activite'),
        ], 201);
    }

    public function mesReservations(Request $request)
    {
        $reservations = Reservation::with(['seance.activite', 'seance.moniteur:id,nom,prenom', 'cheval:id,nom,race', 'paiement'])
            ->where('cavalier_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get();

        return response()->json($reservations);
    }

    public function annulerReservation(Request $request, int $id)
    {
        $reservation = Reservation::where('cavalier_id', $request->user()->id)->findOrFail($id);

        if ($reservation->statut === 'annulee') {
            return response()->json(['message' => 'Réservation déjà annulée.'], 422);
        }

        // Libère la place et le cheval attribué
        $reservation->update([
            'statut' => 'annulee',
            'cheval_id' => null,
        ]);

        return response()->json(['message' => 'Réservation annulée et place libérée.']);
    }
}
