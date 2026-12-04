<?php

namespace App\Http\Controllers\Gestionnaire;

use App\Http\Controllers\Controller;
use App\Models\Cavalier;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CavalierController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nom_complet' => 'required|string|max:150',
            'niveau' => 'required|in:Débutant,Intermédiaire,Confirmé,Expérimenté',
            'telephone' => 'nullable|string|max:30',
            'forfait' => 'nullable|string|max:100',
        ]);

        // Séparer le nom complet en prénom et nom
        $parts = explode(' ', trim($request->nom_complet), 2);
        $prenom = $parts[0];
        $nom = $parts[1] ?? '';

        // Générer un email unique automatiquement
        $emailAuto = Str::slug($request->nom_complet, '.') . '.' . rand(100, 999) . '@equigest.ma';

        $utilisateur = Utilisateur::create([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $emailAuto,
            'mot_de_passe_hash' => Hash::make('password'),
            'role' => 'cavalier',
        ]);

        Cavalier::create([
            'id_utilisateur' => $utilisateur->id_utilisateur,
            'niveau' => $request->niveau,
            'telephone' => $request->telephone,
            'forfait' => $request->forfait ?? 'Carte 10 séances',
        ]);

        return redirect()->route('gestionnaire.dashboard')->with('success', 'Cavalier ajouté avec succès.');
    }

    public function edit($id)
    {
        $cavalier = Cavalier::with('utilisateur')->findOrFail($id);
        return view('gestionnaire.cavaliers.edit', compact('cavalier'));
    }

    public function update(Request $request, $id)
    {
        $cavalier = Cavalier::with('utilisateur')->findOrFail($id);

        $request->validate([
            'nom_complet' => 'required|string|max:150',
            'niveau' => 'required|in:Débutant,Intermédiaire,Confirmé,Expérimenté',
            'telephone' => 'nullable|string|max:30',
            'forfait' => 'nullable|string|max:100',
        ]);

        $parts = explode(' ', trim($request->nom_complet), 2);
        $prenom = $parts[0];
        $nom = $parts[1] ?? '';

        $cavalier->utilisateur->update([
            'prenom' => $prenom,
            'nom' => $nom,
        ]);

        $cavalier->update([
            'niveau' => $request->niveau,
            'telephone' => $request->telephone,
            'forfait' => $request->forfait,
        ]);

        return redirect()->route('gestionnaire.dashboard')->with('success', 'Cavalier modifié avec succès.');
    }

    public function destroy($id)
    {
        $cavalier = Cavalier::with('utilisateur')->findOrFail($id);
        $utilisateur = $cavalier->utilisateur;

        $cavalier->delete();
        if ($utilisateur) {
            $utilisateur->delete();
        }

        return redirect()->route('gestionnaire.dashboard')->with('success', 'Cavalier supprimé.');
    }
}