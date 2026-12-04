<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function index(): JsonResponse
    {
        $paiements = Paiement::with(['reservation.user', 'reservation.seance'])
            ->latest()
            ->get();

        return response()->json($paiements);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'reservation_id' => ['required', 'exists:reservations,id', 'unique:paiements,reservation_id'],
            'montant' => ['required', 'numeric', 'min:0'],
            'date_paiement' => ['nullable', 'date'],
            'moyen_paiement' => ['required', 'in:especes,carte,virement,en_ligne'],
            'statut' => ['nullable', 'in:en_attente,paye,rembourse'],
            'reference_transaction' => ['nullable', 'string', 'max:255'],
        ]);

        $paiement = Paiement::create($validated);

        return response()->json([
            'message' => 'Paiement enregistré avec succès.',
            'data' => $paiement->load(['reservation.user', 'reservation.seance']),
        ], 201);
    }

    public function show(Paiement $paiement): JsonResponse
    {
        return response()->json(
            $paiement->load(['reservation.user', 'reservation.seance'])
        );
    }

    public function update(Request $request, Paiement $paiement): JsonResponse
    {
        $validated = $request->validate([
            'montant' => ['sometimes', 'required', 'numeric', 'min:0'],
            'date_paiement' => ['nullable', 'date'],
            'moyen_paiement' => ['sometimes', 'required', 'in:especes,carte,virement,en_ligne'],
            'statut' => ['sometimes', 'required', 'in:en_attente,paye,rembourse'],
            'reference_transaction' => ['nullable', 'string', 'max:255'],
        ]);

        $paiement->update($validated);

        return response()->json([
            'message' => 'Paiement mis à jour avec succès.',
            'data' => $paiement->load(['reservation.user', 'reservation.seance']),
        ]);
    }

    public function destroy(Paiement $paiement): JsonResponse
    {
        $paiement->delete();

        return response()->json([
            'message' => 'Paiement supprimé avec succès.',
        ]);
    }
}