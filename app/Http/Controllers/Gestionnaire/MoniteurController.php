<?php

namespace App\Http\Controllers\Gestionnaire;

use App\Http\Controllers\Controller;
use App\Models\Moniteur;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MoniteurController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'prenom' => 'required|string|max:100',
            'nom' => 'required|string|max:100',
            'email' => 'required|email|unique:utilisateurs,email',
            'mot_de_passe' => 'required|string|min:6',
            'specialite' => 'nullable|string|max:100',
        ]);

        DB::transaction(function () use ($request) {
            $utilisateur = Utilisateur::create([
                'prenom' => $request->prenom,
                'nom' => $request->nom,
                'email' => $request->email,
                'mot_de_passe_hash' => Hash::make($request->mot_de_passe),
                'role' => 'moniteur',
            ]);

            Moniteur::create([
                'id_utilisateur' => $utilisateur->id_utilisateur,
                'specialite' => $request->specialite,
            ]);
        });

        return redirect()->route('gestionnaire.dashboard')
            ->with('success', 'Moniteur ajouté avec succès. Il est maintenant disponible pour les séances.');
    }

    public function destroy($id)
    {
        $moniteur = Moniteur::findOrFail($id);

        if ($moniteur->seances()->exists()) {
            return redirect()->route('gestionnaire.dashboard')
                ->with('error', 'Impossible de supprimer ce moniteur : il est déjà assigné à des séances.');
        }

        DB::transaction(function () use ($moniteur, $id) {
            $moniteur->delete();
            Utilisateur::where('id_utilisateur', $id)->delete();
        });

        return redirect()->route('gestionnaire.dashboard')
            ->with('success', 'Moniteur supprimé.');
    }
}