<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activite;
use App\Models\Cheval;
use App\Models\Paiement;
use App\Models\Reservation;
use App\Models\Seance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GestionnaireController extends Controller
{
    public function kpi()
    {
        $totalCavaliers = User::where('role', 'Cavalier')->where('statut', 'actif')->count();
        $chevauxDisponibles = Cheval::where('statut', 'disponible')->count();

        $totalCapacite = Seance::where('statut', '!=', 'annulee')->sum('capacite_max');
        $reservationsAcceptees = Reservation::where('statut', 'acceptee')->count();
        $tauxRemplissage = $totalCapacite > 0
            ? round(($reservationsAcceptees / $totalCapacite) * 100, 2)
            : 0;

        $totalEncaisseMad = Paiement::where('statut', 'valide')->sum('montant_mad');

        return response()->json([
            'total_cavaliers' => $totalCavaliers,
            'chevaux_disponibles' => $chevauxDisponibles,
            'taux_remplissage_pourcent' => $tauxRemplissage,
            'total_encaisse_mad' => (float) $totalEncaisseMad,
        ]);
    }

    public function traiterReservation(Request $request, int $id)
    {
        $data = $request->validate([
            'decision' => 'required|in:acceptee,refusee',
            'motif_refus' => 'nullable|string|max:255',
        ]);

        $reservation = Reservation::with('seance')->findOrFail($id);

        if ($data['decision'] === 'acceptee' && $reservation->seance->places_restantes <= 0) {
            return response()->json(['message' => 'Impossible d’accepter : capacité maximale atteinte.'], 422);
        }

        $reservation->update([
            'statut' => $data['decision'],
            'gestionnaire_id' => $request->user()->id,
            'date_traitement' => Carbon::now(),
            'motif_refus' => $data['decision'] === 'refusee' ? ($data['motif_refus'] ?? null) : null,
        ]);

        return response()->json([
            'message' => 'Demande mise à jour.',
            'reservation' => $reservation,
        ]);
    }

    public function enregistrerPaiement(Request $request)
    {
        $data = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'montant_mad' => 'required|numeric|min:1',
            'mode_paiement' => 'required|in:especes,carte,virement,cheque',
            'statut' => 'required|in:en_attente,valide',
        ]);

        $reservation = Reservation::findOrFail($data['reservation_id']);
        if ($reservation->statut !== 'acceptee') {
            return response()->json(['message' => 'Le paiement nécessite une réservation acceptée.'], 422);
        }

        $paiement = Paiement::updateOrCreate(
            ['reservation_id' => $reservation->id],
            [
                'montant_mad' => $data['montant_mad'],
                'mode_paiement' => $data['mode_paiement'],
                'statut' => $data['statut'],
                'date_paiement' => Carbon::now(),
            ]
        );

        return response()->json(['message' => 'Paiement enregistré.', 'paiement' => $paiement], 201);
    }

    // --- CRUD Séances (avec vérification non-chevauchement moniteur) ---
    public function storeSeance(Request $request)
    {
        $data = $request->validate([
            'activite_id' => 'required|exists:activites,id',
            'moniteur_id' => 'required|exists:users,id',
            'date_seance' => 'required|date',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'niveau_requis' => 'required|string',
            'capacite_max' => 'required|integer|min:1',
        ]);

        $conflitMoniteur = Seance::where('moniteur_id', $data['moniteur_id'])
            ->where('date_seance', $data['date_seance'])
            ->where('statut', '!=', 'annulee')
            ->where('heure_debut', '<', $data['heure_fin'])
            ->where('heure_fin', '>', $data['heure_debut'])
            ->exists();

        if ($conflitMoniteur) {
            return response()->json(['message' => 'Ce moniteur anime déjà une séance sur ce créneau.'], 422);
        }

        $seance = Seance::create($data);
        return response()->json($seance, 201);
    }

    // --- CRUD Chevaux & Désactivation logique ---
    public function indexChevaux() { return response()->json(Cheval::all()); }

    public function storeCheval(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:100',
            'race' => 'nullable|string|max:100',
            'age' => 'nullable|integer|min:1',
            'niveau_requis' => 'nullable|string|max:50',
            'statut' => 'in:disponible,au_repos,blesse,inactif',
        ]);
        return response()->json(Cheval::create($data), 201);
    }

    public function desactiverCheval(int $id)
    {
        $cheval = Cheval::findOrFail($id);
        $cheval->update(['statut' => 'inactif']);
        return response()->json(['message' => 'Cheval désactivé (statut inactif).', 'cheval' => $cheval]);
    }

    // --- CRUD Utilisateurs & Désactivation logique ---
    public function indexUsers() { return response()->json(User::all()); }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'telephone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6',
            'role' => 'required|in:Cavalier,Moniteur,Gestionnaire',
            'niveau_galop' => 'nullable|string|max:50',
            'specialite' => 'nullable|string|max:100',
        ]);
        $data['password'] = Hash::make($data['password']);
        return response()->json(User::create($data), 201);
    }

    public function desactiverUser(int $id)
    {
        $user = User::findOrFail($id);
        $user->update(['statut' => 'inactif']);
        return response()->json(['message' => 'Utilisateur désactivé (statut inactif).', 'user' => $user]);
    }

    // --- CRUD Activités ---
    public function indexActivites() { return response()->json(Activite::all()); }

    public function storeActivite(Request $request)
    {
        $data = $request->validate([
            'libelle' => 'required|string|max:150',
            'description' => 'nullable|string',
            'tarif_mad' => 'required|numeric|min:0',
        ]);
        return response()->json(Activite::create($data), 201);
    }
}
