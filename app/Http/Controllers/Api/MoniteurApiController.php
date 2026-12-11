<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cheval;
use App\Models\Moniteur;
use App\Models\Reservation;
use App\Models\Seance;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Espace moniteur : chaque moniteur ne voit QUE ses propres données
 * (toutes les requêtes sont filtrées par l'id du moniteur connecté).
 */
class MoniteurApiController extends Controller
{
    private function nom($utilisateur): string
    {
        return $utilisateur ? trim($utilisateur->prenom . ' ' . $utilisateur->nom) : '—';
    }

    // Mes informations
    public function profil(Request $request)
    {
        $u = $request->user();
        $moniteur = Moniteur::find($u->id_utilisateur);

        return response()->json([
            'id' => $u->id_utilisateur,
            'nom' => $this->nom($u),
            'email' => $u->email,
            'specialite' => $moniteur?->specialite ?? '—',
        ]);
    }

    // Mon planning : uniquement les séances qui me sont affectées
    public function cours(Request $request)
    {
        $moi = $request->user()->id_utilisateur;

        return Seance::with(['activite', 'reservations.cavalier.utilisateur', 'reservations.cheval'])
            ->where('id_moniteur', $moi)
            ->orderBy('date_seance')
            ->orderBy('heure_debut')
            ->get()
            ->map(function ($s) {
                $reservations = $s->reservations->whereIn('statut', ['acceptee', 'en_attente', 'confirmee']);

                return [
                    'id' => $s->id_seance,
                    'titre' => $s->activite->libelle ?? '—',
                    'jour' => Carbon::parse($s->date_seance)->locale('fr')->translatedFormat('l'),
                    'date' => Carbon::parse($s->date_seance)->format('d/m/Y'),
                    'heure' => substr($s->heure_debut, 0, 5),
                    'places' => (int) $s->capacite_max,
                    'inscrits' => $s->reservations->whereIn('statut', ['acceptee', 'confirmee'])->count(),
                    'reservations' => $reservations->map(fn ($r) => [
                        'id' => $r->id_reservation,
                        'cavalier' => $this->nom($r->cavalier?->utilisateur),
                        'niveau' => $r->cavalier->niveau ?? '—',
                        'statut' => $r->statut,
                        'id_cheval' => $r->id_cheval,
                        'cheval' => $r->cheval->nom ?? null,
                    ])->values(),
                ];
            })->values();
    }

    // Chevaux disponibles (lecture seule) pour l'affectation
    public function chevaux(Request $request)
    {
        $moniteurId = $request->user()->id_utilisateur;

        return Cheval::where(function ($query) use ($moniteurId) {
            $query->where('statut', 'disponible')
                ->orWhereHas('moniteurs', fn ($moniteurs) => $moniteurs
                    ->where('moniteurs.id_utilisateur', $moniteurId))
                ->orWhereHas('reservations', fn ($reservations) => $reservations
                    ->whereHas('seance', fn ($seances) => $seances
                        ->where('id_moniteur', $moniteurId)));
        })->orderBy('nom')->get()
            ->map(fn ($h) => ['id' => $h->id_cheval, 'nom' => $h->nom])
            ->values();
    }

    // Affecter (ou retirer) un cheval à une réservation acceptée DE MES séances
    public function affecterCheval(Request $request, $id)
    {
        $data = $request->validate([
            'id_cheval' => 'nullable|integer|exists:chevaux,id_cheval',
        ]);

        $reservation = Reservation::with('seance')->findOrFail($id);

        // Sécurité : la séance doit être la mienne
        if ((int) $reservation->seance->id_moniteur !== (int) $request->user()->id_utilisateur) {
            return response()->json(['message' => 'Cette séance ne vous est pas affectée.'], 403);
        }

        if (! in_array($reservation->statut, ['acceptee', 'confirmee'], true)) {
            return response()->json(['message' => 'Seules les réservations acceptées ou confirmées peuvent avoir un cheval.'], 422);
        }

        if (!empty($data['id_cheval'])) {
            $cheval = Cheval::find($data['id_cheval']);
            if ($cheval->statut !== 'disponible' && (int) $reservation->id_cheval !== (int) $cheval->id_cheval) {
                return response()->json(['message' => "Ce cheval n'est pas disponible."], 422);
            }
        }

        $reservation->update(['id_cheval' => $data['id_cheval'] ?? null]);

        return response()->json(['ok' => true]);
    }
}
