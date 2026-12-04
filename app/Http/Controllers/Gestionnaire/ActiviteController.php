<?php

namespace App\Http\Controllers\Gestionnaire;

use App\Http\Controllers\Controller;
use App\Models\Activite;
use Illuminate\Http\Request;

class ActiviteController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'libelle' => 'required|string|max:100|unique:activites,libelle',
        ]);

        Activite::create([
            'libelle' => $request->libelle,
        ]);

        return redirect()->route('gestionnaire.dashboard')->with('success', 'Activité ajoutée avec succès.');
    }

    public function destroy($id)
    {
        $activite = Activite::findOrFail($id);
        $activite->delete();

        return redirect()->route('gestionnaire.dashboard')->with('success', 'Activité supprimée.');
    }
}