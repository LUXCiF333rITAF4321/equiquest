<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CavalierController extends Controller
{
    public function index(): JsonResponse
    {
        $cavaliers = User::where('role', 'cavalier')
            ->with('reservations')
            ->latest()
            ->get();

        return response()->json($cavaliers);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'niveau' => ['nullable', 'string', 'max:100'],
            'forfait' => ['nullable', 'string', 'max:100'],
        ]);

        $validated['role'] = 'cavalier';

        $cavalier = User::create($validated);

        return response()->json([
            'message' => 'Cavalier ajouté avec succès.',
            'data' => $cavalier,
        ], 201);
    }

    public function show(User $cavalier): JsonResponse
    {
        abort_if($cavalier->role !== 'cavalier', 404, 'Cavalier introuvable.');

        return response()->json($cavalier->load('reservations.seance'));
    }

    public function update(Request $request, User $cavalier): JsonResponse
    {
        abort_if($cavalier->role !== 'cavalier', 404, 'Cavalier introuvable.');

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($cavalier->id)],
            'password' => ['sometimes', 'required', 'string', 'min:6'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'niveau' => ['nullable', 'string', 'max:100'],
            'forfait' => ['nullable', 'string', 'max:100'],
        ]);

        $cavalier->update($validated);

        return response()->json([
            'message' => 'Cavalier mis à jour avec succès.',
            'data' => $cavalier,
        ]);
    }

    public function destroy(User $cavalier): JsonResponse
    {
        abort_if($cavalier->role !== 'cavalier', 404, 'Cavalier introuvable.');

        $cavalier->delete();

        return response()->json([
            'message' => 'Cavalier supprimé avec succès.',
        ]);
    }
}