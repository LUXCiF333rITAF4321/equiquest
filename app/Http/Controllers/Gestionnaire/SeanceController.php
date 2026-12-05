<?php

namespace App\Http\Controllers\Gestionnaire;

use App\Http\Controllers\Controller;
use App\Models\Seance;
use Illuminate\Http\Request;

class SeanceController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'id_activite' => 'required|exists:activites,id_activite',
            'id_moniteur' => 'required|exists:moniteurs,id_utilisateur',
            'date_seance' => 'required|date',
            'heure_debut' => 'required',
            'heure_fin' => 'required|after:heure_debut',
            'capacite_max' => 'required|integer|min:1',
            'prix' => 'required|numeric|min:0',
        ]);

        // Vérifier que le moniteur n'a pas déjà une séance sur ce créneau
        $conflit = Seance::where('id_moniteur', $request->id_moniteur)
            ->where('date_seance', $request->date_seance)
            ->where('statut', '!=', 'annulee')
            ->where(function ($query) use ($request) {
                $query->where('heure_debut', '<', $request->heure_fin)
                      ->where('heure_fin', '>', $request->heure_debut);
            })
            ->exists();

        if ($conflit) {
            return redirect()->route('gestionnaire.dashboard')
                ->with('error', 'Ce moniteur anime déjà une séance sur ce créneau horaire.');
        }

        Seance::create([
            'id_activite' => $request->id_activite,
            'id_moniteur' => $request->id_moniteur,
            'date_seance' => $request->date_seance,
            'heure_debut' => $request->heure_debut,
            'heure_fin' => $request->heure_fin,
            'capacite_max' => $request->capacite_max,
            'prix' => $request->prix,
            'statut' => 'planifiee',
        ]);

        return redirect()->route('gestionnaire.dashboard')->with('success', 'Séance planifiée avec succès.');
    }

    public function updateStatut(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|in:planifiee,terminee,annulee',
        ]);

        $seance = Seance::findOrFail($id);
        $seance->update(['statut' => $request->statut]);

        return redirect()->route('gestionnaire.dashboard')->with('success', 'Statut de la séance mis à jour.');
    }

   public function destroy($id)
    {
        $seance = Seance::findOrFail($id);

        if ($seance->reservations()->exists()) {
            return redirect()->route('gestionnaire.dashboard')
                ->with('error', 'Impossible de supprimer cette séance : des réservations y sont déjà rattachées. Passez plutôt son statut à « Annulée ».');
        }

        $seance->delete();

        return redirect()->route('gestionnaire.dashboard')
            ->with('success', 'Séance supprimée.');
    }
    }