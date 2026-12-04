<?php

namespace App\Http\Controllers;

use App\Models\Seance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SeanceController extends Controller
{
    public function index(): JsonResponse
    {
        $seances = Seance::with('moniteur.user')->latest()->get();

        return response()->json($seances);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'moniteur_id' => ['required', 'exists:moniteurs,id'],
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type_activite' => ['required', 'string', 'max:100'],
            'niveau_requis' => ['nullable', 'string', 'max:100'],
            'date_seance' => ['required', 'date'],
            'heure_debut' => ['required', 'date_format:H:i'],
            'duree' => ['required', 'integer', 'min:15', 'max:480'],
            'capacite' => ['required', 'integer', 'min:1', 'max:50'],
            'tarif' => ['required', 'numeric', 'min:0'],
            'statut' => ['nullable', 'in:planifiee,complete,annulee,terminee'],
        ]);

        $seance = Seance::create($validated);

        return response()->json([
            'message' => 'Séance créée avec succès.',
            'data' => $seance->load('moniteur.user'),
        ], 201);
    }

    public function show(Seance $seance): JsonResponse
    {
        return response()->json($seance->load('moniteur.user'));
    }

    public function update(Request $request, Seance $seance): JsonResponse
    {
        $validated = $request->validate([
            'moniteur_id' => ['sometimes', 'required', 'exists:moniteurs,id'],
            'titre' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type_activite' => ['sometimes', 'required', 'string', 'max:100'],
            'niveau_requis' => ['nullable', 'string', 'max:100'],
            'date_seance' => ['sometimes', 'required', 'date'],
            'heure_debut' => ['sometimes', 'required', 'date_format:H:i'],
            'duree' => ['sometimes', 'required', 'integer', 'min:15', 'max:480'],
            'capacite' => ['sometimes', 'required', 'integer', 'min:1', 'max:50'],
            'tarif' => ['sometimes', 'required', 'numeric', 'min:0'],
            'statut' => ['sometimes', 'in:planifiee,complete,annulee,terminee'],
        ]);

        $seance->update($validated);

        return response()->json([
            'message' => 'Séance mise à jour avec succès.',
            'data' => $seance->load('moniteur.user'),
        ]);
    }

    public function destroy(Seance $seance): JsonResponse
    {
        $seance->delete();

        return response()->json([
            'message' => 'Séance supprimée avec succès.',
        ]);
    }
}