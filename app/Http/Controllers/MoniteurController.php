<?php

namespace App\Http\Controllers;

use App\Models\Moniteur;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MoniteurController extends Controller
{
    public function index(): JsonResponse
    {
        $moniteurs = Moniteur::with('user')->latest()->get();

        return response()->json($moniteurs);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id', 'unique:moniteurs,user_id'],
            'specialite' => ['required', 'string', 'max:255'],
            'experience' => ['required', 'integer', 'min:0', 'max:60'],
            'telephone' => ['nullable', 'string', 'max:30'],
        ]);

        $moniteur = Moniteur::create($validated);

        return response()->json([
            'message' => 'Moniteur ajouté avec succès.',
            'data' => $moniteur->load('user'),
        ], 201);
    }

    public function show(Moniteur $moniteur): JsonResponse
    {
        return response()->json($moniteur->load('user'));
    }

    public function update(Request $request, Moniteur $moniteur): JsonResponse
    {
        $validated = $request->validate([
            'specialite' => ['sometimes', 'required', 'string', 'max:255'],
            'experience' => ['sometimes', 'required', 'integer', 'min:0', 'max:60'],
            'telephone' => ['nullable', 'string', 'max:30'],
        ]);

        $moniteur->update($validated);

        return response()->json([
            'message' => 'Moniteur mis à jour avec succès.',
            'data' => $moniteur->load('user'),
        ]);
    }

    public function destroy(Moniteur $moniteur): JsonResponse
    {
        $moniteur->delete();

        return response()->json([
            'message' => 'Moniteur supprimé avec succès.',
        ]);
    }
}