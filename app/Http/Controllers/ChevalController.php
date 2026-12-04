<?php

namespace App\Http\Controllers;

use App\Models\Cheval;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChevalController extends Controller
{
    /**
     * READ : Afficher la liste de tous les chevaux.
     */
    public function index(): JsonResponse
    {
        $chevaux = Cheval::latest()->get();

        return response()->json($chevaux);
    }

    /**
     * CREATE : Enregistrer un nouveau cheval.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'race' => ['required', 'string', 'max:255'],
            'age' => ['required', 'integer', 'min:0', 'max:45'],
            'sexe' => ['required', 'in:male,femelle,hongre'],
            'robe' => ['required', 'string', 'max:255'],
            'etat_sante' => ['nullable', 'string', 'max:255'],
            'disponible' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $cheval = Cheval::create($validated);

        return response()->json([
            'message' => 'Cheval ajouté avec succès.',
            'data' => $cheval,
        ], 201);
    }

    /**
     * READ : Afficher un cheval précis.
     */
    public function show(Cheval $cheval): JsonResponse
    {
        return response()->json($cheval);
    }

    /**
     * UPDATE : Modifier un cheval existant.
     */
    public function update(Request $request, Cheval $cheval): JsonResponse
    {
        $validated = $request->validate([
            'nom' => ['sometimes', 'required', 'string', 'max:255'],
            'race' => ['sometimes', 'required', 'string', 'max:255'],
            'age' => ['sometimes', 'required', 'integer', 'min:0', 'max:45'],
            'sexe' => ['sometimes', 'required', 'in:male,femelle,hongre'],
            'robe' => ['sometimes', 'required', 'string', 'max:255'],
            'etat_sante' => ['nullable', 'string', 'max:255'],
            'disponible' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $cheval->update($validated);

        return response()->json([
            'message' => 'Cheval mis à jour avec succès.',
            'data' => $cheval,
        ]);
    }

    /**
     * DELETE : Supprimer un cheval.
     */
    public function destroy(Cheval $cheval): JsonResponse
    {
        $cheval->delete();

        return response()->json([
            'message' => 'Cheval supprimé avec succès.',
        ]);
    }
}