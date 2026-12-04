<?php

namespace App\Http\Controllers;

use App\Models\Affectation;
use App\Models\Cheval;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AffectationController extends Controller
{
    public function index(): JsonResponse
    {
        $affectations = Affectation::with(['cheval', 'reservation.user', 'reservation.seance'])
            ->latest()
            ->get();

        return response()->json($affectations);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'reservation_id' => ['required', 'exists:reservations,id', 'unique:affectations,reservation_id'],
            'cheval_id' => ['required', 'exists:chevaux,id'],
            'notes' => ['nullable', 'string'],
        ]);

        $cheval = Cheval::findOrFail($validated['cheval_id']);
        if (! $cheval->disponible) {
            return response()->json([
                'message' => 'Ce cheval n\'est pas disponible actuellement.',
            ], 422);
        }

        $reservation = Reservation::with('seance')->findOrFail($validated['reservation_id']);

        if ($this->chevalEnConflit($cheval->id, $reservation)) {
            return response()->json([
                'message' => 'Ce cheval est déjà affecté à une autre séance sur ce créneau horaire.',
            ], 422);
        }

        $affectation = Affectation::create($validated);

        return response()->json([
            'message' => 'Cheval affecté avec succès.',
            'data' => $affectation->load(['cheval', 'reservation.user', 'reservation.seance']),
        ], 201);
    }

    public function show(Affectation $affectation): JsonResponse
    {
        return response()->json(
            $affectation->load(['cheval', 'reservation.user', 'reservation.seance'])
        );
    }

    public function update(Request $request, Affectation $affectation): JsonResponse
    {
        $validated = $request->validate([
            'cheval_id' => ['sometimes', 'required', 'exists:chevaux,id'],
            'notes' => ['nullable', 'string'],
        ]);

        if (isset($validated['cheval_id'])) {
            $cheval = Cheval::findOrFail($validated['cheval_id']);
            if (! $cheval->disponible) {
                return response()->json([
                    'message' => 'Ce cheval n\'est pas disponible actuellement.',
                ], 422);
            }

            $reservation = $affectation->reservation()->with('seance')->firstOrFail();

            if ($this->chevalEnConflit($cheval->id, $reservation, $affectation->id)) {
                return response()->json([
                    'message' => 'Ce cheval est déjà affecté à une autre séance sur ce créneau horaire.',
                ], 422);
            }
        }

        $affectation->update($validated);

        return response()->json([
            'message' => 'Affectation mise à jour avec succès.',
            'data' => $affectation->load(['cheval', 'reservation.user', 'reservation.seance']),
        ]);
    }

    public function destroy(Affectation $affectation): JsonResponse
    {
        $affectation->delete();

        return response()->json([
            'message' => 'Affectation supprimée avec succès.',
        ]);
    }

    /**
     * Vérifie si un cheval est déjà affecté à une séance qui chevauche le même créneau.
     */
    private function chevalEnConflit(int $chevalId, Reservation $reservation, ?int $ignoreAffectationId = null): bool
    {
        $seance = $reservation->seance;
        $date = $seance->date_seance->format('Y-m-d');
        $debut = Carbon::parse($date . ' ' . $seance->heure_debut);
        $fin = $debut->copy()->addMinutes($seance->duree);

        $autresAffectations = Affectation::with('reservation.seance')
            ->where('cheval_id', $chevalId)
            ->when($ignoreAffectationId, fn ($q) => $q->where('id', '!=', $ignoreAffectationId))
            ->whereHas('reservation', function ($q) use ($date) {
                $q->whereIn('statut', ['en_attente', 'acceptee'])
                    ->whereHas('seance', fn ($sq) => $sq->whereDate('date_seance', $date));
            })
            ->get();

        foreach ($autresAffectations as $autre) {
            $autreSeance = $autre->reservation->seance;
            $autreDebut = Carbon::parse($date . ' ' . $autreSeance->heure_debut);
            $autreFin = $autreDebut->copy()->addMinutes($autreSeance->duree);

            if ($debut->lt($autreFin) && $fin->gt($autreDebut)) {
                return true;
            }
        }

        return false;
    }
}