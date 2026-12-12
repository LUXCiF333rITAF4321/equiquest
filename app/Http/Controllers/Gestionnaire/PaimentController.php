<?php

namespace App\Http\Controllers\Gestionnaire;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'id_reservation' => 'required|exists:reservations,id_reservation',
            'montant' => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
            'statut' => 'required|in:valide,en_attente,rembourse',
        ]);

        Paiement::create([
            'id_reservation' => $request->id_reservation,
            'montant' => $request->montant,
            'date_paiement' => $request->date_paiement,
            'statut' => $request->statut,
        ]);

        return redirect()->route('gestionnaire.dashboard')->with('success', 'Paiement enregistré avec succès.');
    }

    public function updateStatut(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|in:valide,en_attente,rembourse',
        ]);

        $paiement = Paiement::findOrFail($id);
        $paiement->update(['statut' => $request->statut]);

        return redirect()->route('gestionnaire.dashboard')->with('success', 'Statut du paiement mis à jour.');
    }

    public function destroy($id)
    {
        $paiement = Paiement::findOrFail($id);
        $paiement->delete();

        return redirect()->route('gestionnaire.dashboard')->with('success', 'Paiement supprimé.');
    }
}