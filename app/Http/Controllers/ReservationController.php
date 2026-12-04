<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Seance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(): JsonResponse
    {
        $reservations = Reservation::with(['user', 'seance.moniteur.user'])
            ->latest()
            ->get();

        return response()->json($reservations);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'seance_id' => ['required', 'exists:seances,id'],
            'date_reservation' => ['required', 'date'],
            'nb_participants' => ['nullable', 'integer', 'min:1', 'max:20'],
            'message' => ['nullable', 'string'],
            'statut' => ['nullable', 'in:en_attente,acceptee,refusee,annulee'],
        ]);

        $nbParticipants = $validated['nb_participants'] ?? 1;
        $seance = Seance::findOrFail($validated['seance_id']);

        $placesOccupees = $seance->reservations()
            ->whereIn('statut', ['en_attente', 'acceptee'])
            ->sum('nb_participants');

        if (($placesOccupees + $nbParticipants) > $seance->capacite) {
            return response()->json([
                'message' => 'Capacité maximale de la séance dépassée.',
                'places_restantes' => max(0, $seance->capacite - $placesOccupees),
            ], 422);
        }

        $validated['nb_participants'] = $nbParticipants;
        $reservation = Reservation::create($validated);

        return response()->json([
            'message' => 'Réservation enregistrée avec succès.',
            'data' => $reservation->load(['user', 'seance']),
        ], 201);
    }

    public function show(Reservation $reservation): JsonResponse
    {
        return response()->json($reservation->load(['user', 'seance.moniteur.user']));
    }

    public function update(Request $request, Reservation $reservation): JsonResponse
    {
        $validated = $request->validate([
            'date_reservation' => ['sometimes', 'required', 'date'],
            'nb_participants' => ['sometimes', 'required', 'integer', 'min:1', 'max:20'],
            'message' => ['nullable', 'string'],
            'statut' => ['sometimes', 'required', 'in:en_attente,acceptee,refusee,annulee'],
        ]);

        $nouveauStatut = $validated['statut'] ?? $reservation->statut;
        $nouveauNb = $validated['nb_participants'] ?? $reservation->nb_participants;

        if (in_array($nouveauStatut, ['en_attente', 'acceptee'], true)) {
            $seance = $reservation->seance;
            $autresPlaces = $seance->reservations()
                ->where('id', '!=', $reservation->id)
                ->whereIn('statut', ['en_attente', 'acceptee'])
                ->sum('nb_participants');

            if (($autresPlaces + $nouveauNb) > $seance->capacite) {
                return response()->json([
                    'message' => 'Capacité maximale de la séance dépassée.',
                    'places_restantes' => max(0, $seance->capacite - $autresPlaces),
                ], 422);
            }
        }

        $reservation->update($validated);

        return response()->json([
            'message' => 'Réservation mise à jour avec succès.',
            'data' => $reservation->load(['user', 'seance']),
        ]);
    }

    public function destroy(Reservation $reservation): JsonResponse
    {
        $reservation->delete();

        return response()->json([
            'message' => 'Réservation supprimée avec succès.',
        ]);
    }
}