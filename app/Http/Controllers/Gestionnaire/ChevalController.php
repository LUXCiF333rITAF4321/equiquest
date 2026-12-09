<?php

namespace App\Http\Controllers\Gestionnaire;

use App\Http\Controllers\Controller;
use App\Models\Cheval;
use Illuminate\Http\Request;

class ChevalController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'race' => 'nullable|string|max:100',
            'robe' => 'nullable|string|max:100',
            'statut' => 'required|in:disponible,au_repos,blesse',
        ]);

        Cheval::create([
            'nom' => $request->nom,
            'race' => $request->race,
            'robe' => $request->robe,
            'statut' => $request->statut,
        ]);

        return redirect()->route('gestionnaire.dashboard')->with('success', 'Cheval ajouté avec succès.');
    }

    // Changement rapide de statut depuis le tableau
    public function updateStatut(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|in:disponible,au_repos,blesse',
        ]);

        $cheval = Cheval::findOrFail($id);
        $cheval->update(['statut' => $request->statut]);

        return redirect()->route('gestionnaire.dashboard')->with('success', 'Statut du cheval mis à jour.');
    }

    public function destroy($id)
    {
        $cheval = Cheval::findOrFail($id);
        $cheval->delete();

        return redirect()->route('gestionnaire.dashboard')->with('success', 'Cheval supprimé.');
    }
}