<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activite;
use App\Models\Cavalier;
use App\Models\Cheval;
use App\Models\Moniteur;
use App\Models\Paiement;
use App\Models\Reservation;
use App\Models\Seance;
use App\Models\Utilisateur;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Renvoie les données de la base dans le FORMAT attendu par le frontend React
 * (voir src/lib/data.ts : id, nom, niveau, tel, forfait, ...).
 */
class GestionnaireApiController extends Controller
{
    // Statuts des chevaux : base de données  <->  libellés du frontend
    private const STATUT_CHEVAL = [
        'disponible' => 'Disponible',
        'au_repos'   => 'Repos',
        'blesse'     => 'Soins',
    ];

    private function nomComplet($utilisateur): string
    {
        return $utilisateur ? trim($utilisateur->prenom . ' ' . $utilisateur->nom) : '—';
    }

    private function cavalierJson(Cavalier $c): array
    {
        return [
            'id' => $c->id_utilisateur,
            'nom' => $this->nomComplet($c->utilisateur),
            'niveau' => $c->niveau,
            'tel' => $c->telephone ?: '—',
            'forfait' => $c->forfait ?: 'À la séance',
        ];
    }

    // ---------- Cavaliers ----------
    public function cavaliers()
    {
        return Cavalier::with('utilisateur')->get()->map(fn ($c) => $this->cavalierJson($c))->values();
    }

    public function storeCavalier(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:150',
            'niveau' => 'required|string|max:50',
            'telephone' => 'nullable|string|max:30',
            'forfait' => 'nullable|string|max:100',
            'date_naissance' => 'nullable|date',
        ]);

        $parts = explode(' ', trim($data['nom']), 2);

        $cavalier = DB::transaction(function () use ($data, $parts) {
            $u = Utilisateur::create([
                'prenom' => $parts[0],
                'nom' => $parts[1] ?? '',
                'email' => Str::slug($data['nom'], '.') . '.' . rand(100, 999) . '@equigest.ma',
                'mot_de_passe_hash' => Hash::make('password'),
                'role' => 'cavalier',
            ]);

            return Cavalier::create([
                'id_utilisateur' => $u->id_utilisateur,
                'niveau' => $data['niveau'],
                'telephone' => $data['telephone'] ?? null,
                'forfait' => $data['forfait'] ?? null,
                'date_naissance' => $data['date_naissance'] ?? null,
            ]);
        });

        return response()->json($this->cavalierJson($cavalier->load('utilisateur')), 201);
    }

    // Supprime un cavalier. S'il a des réservations, on répond 409 (rien n'est supprimé)
    // sauf si le frontend renvoie ?force=1 après confirmation : dans ce cas on supprime
    // aussi ses paiements puis ses réservations.
    public function destroyCavalier(Request $request, $id)
    {
        $cavalier = Cavalier::with('utilisateur')->findOrFail($id);
        $force = $request->boolean('force');

        $idsReservations = Reservation::where('id_cavalier', $cavalier->id_utilisateur)
            ->pluck('id_reservation');

        if ($idsReservations->isNotEmpty() && !$force) {
            return response()->json([
                'message' => 'Ce cavalier a des réservations.',
                'reservations' => $idsReservations->count(),
            ], 409);
        }

        try {
            DB::transaction(function () use ($cavalier, $idsReservations) {
                Paiement::whereIn('id_reservation', $idsReservations)->delete();
                Reservation::whereIn('id_reservation', $idsReservations)->delete();

                $utilisateur = $cavalier->utilisateur;
                $cavalier->delete();
                $utilisateur?->delete();
            });
        } catch (QueryException $e) {
            return response()->json(['message' => 'Suppression impossible.'], 409);
        }

        return response()->json(['ok' => true]);
    }

    // ---------- Chevaux ----------
    public function chevaux()
    {
        return Cheval::all()->map(fn ($h) => [
            'id' => $h->id_cheval,
            'nom' => $h->nom,
            'race' => $h->race ?: '—',
            'robe' => $h->robe ?: '—',
            'statut' => self::STATUT_CHEVAL[$h->statut] ?? 'Disponible',
        ])->values();
    }

    public function updateStatutCheval(Request $request, $id)
    {
        $data = $request->validate(['statut' => 'required|in:Disponible,Repos,Soins']);

        $cheval = Cheval::findOrFail($id);
        $cheval->update(['statut' => array_search($data['statut'], self::STATUT_CHEVAL, true)]);

        return response()->json(['ok' => true]);
    }

    // ---------- Moniteurs ----------
    public function moniteurs()
    {
        return Moniteur::with('utilisateur')->get()->map(fn ($m) => [
            'id' => $m->id_utilisateur,
            'nom' => $this->nomComplet($m->utilisateur),
            'specialite' => $m->specialite,
            'actif' => (bool) $m->utilisateur?->actif,
        ])->values();
    }

    // ---------- Affectations ----------
    public function activites()
    {
        return Activite::orderBy('libelle')->get()->map(fn ($activite) => [
            'id' => $activite->id_activite,
            'nom' => $activite->libelle,
        ])->values();
    }

    public function affectations()
    {
        return Reservation::with([
            'seance.activite',
            'seance.moniteur.utilisateur',
            'cavalier.utilisateur',
            'cheval',
        ])
            ->where('statut', 'confirmee')
            ->get()
            ->sortBy(fn ($reservation) => $reservation->seance->date_seance.' '.$reservation->seance->heure_debut)
            ->map(fn ($reservation) => [
                'id' => $reservation->id_reservation,
                'date' => Carbon::parse($reservation->seance->date_seance)->format('Y-m-d'),
                'heure_debut' => substr($reservation->seance->heure_debut, 0, 5),
                'heure_fin' => substr($reservation->seance->heure_fin, 0, 5),
                'moniteur' => $this->nomComplet($reservation->seance->moniteur?->utilisateur),
                'cavalier' => $this->nomComplet($reservation->cavalier?->utilisateur),
                'cheval' => $reservation->cheval?->nom ?? '—',
                'activite' => $reservation->seance->activite?->libelle ?? '—',
            ])
            ->values();
    }

    public function storeAffectation(Request $request)
    {
        $data = $request->validate([
            'id_moniteur' => ['required', 'integer', 'exists:moniteurs,id_utilisateur'],
            'id_cavalier' => ['required', 'integer', 'exists:cavaliers,id_utilisateur'],
            'id_cheval' => [
                'required',
                'integer',
                Rule::exists('chevaux', 'id_cheval')->where('statut', 'disponible'),
            ],
            'id_activite' => ['required', 'integer', 'exists:activites,id_activite'],
            'date_seance' => ['required', 'date_format:Y-m-d'],
            'heure_debut' => ['required', 'date_format:H:i'],
            'heure_fin' => ['required', 'date_format:H:i', 'after:heure_debut'],
            'prix' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:999999.99'],
        ]);

        $gestionnaireId = $request->user()->id_utilisateur;
        $dateTraitement = now()->toDateString();

        DB::transaction(function () use ($data, $gestionnaireId, $dateTraitement) {
            $moniteurActif = Moniteur::whereKey($data['id_moniteur'])
                ->whereHas('utilisateur', fn ($query) => $query
                    ->where('role', 'moniteur')
                    ->where('actif', true))
                ->exists();

            if (! $moniteurActif) {
                throw ValidationException::withMessages([
                    'id_moniteur' => ['Le moniteur sélectionné est inactif ou invalide.'],
                ]);
            }

            $cavalierActif = Cavalier::whereKey($data['id_cavalier'])
                ->whereHas('utilisateur', fn ($query) => $query
                    ->where('role', 'cavalier')
                    ->where('actif', true))
                ->exists();

            if (! $cavalierActif) {
                throw ValidationException::withMessages([
                    'id_cavalier' => ['Le cavalier sélectionné est inactif ou invalide.'],
                ]);
            }

            $cheval = Cheval::whereKey($data['id_cheval'])->lockForUpdate()->first();

            if (! $cheval || $cheval->statut !== 'disponible') {
                throw ValidationException::withMessages([
                    'id_cheval' => ["Le cheval sélectionné n'est plus disponible."],
                ]);
            }

            $seance = Seance::where('id_moniteur', $data['id_moniteur'])
                ->where('id_activite', $data['id_activite'])
                ->where('date_seance', $data['date_seance'])
                ->where('heure_debut', $data['heure_debut'])
                ->where('heure_fin', $data['heure_fin'])
                ->lockForUpdate()
                ->first();

            if ($seance) {
                $reservationsActives = $seance->reservations()
                    ->whereIn('statut', ['en_attente', 'acceptee', 'confirmee'])
                    ->count();

                if ($reservationsActives >= $seance->capacite_max) {
                    throw ValidationException::withMessages([
                        'date_seance' => ['Ce créneau est déjà complet.'],
                    ]);
                }
            } else {
                $seance = Seance::create([
                    'id_moniteur' => $data['id_moniteur'],
                    'id_activite' => $data['id_activite'],
                    'date_seance' => $data['date_seance'],
                    'heure_debut' => $data['heure_debut'],
                    'heure_fin' => $data['heure_fin'],
                    'capacite_max' => 1,
                    'prix' => $data['prix'] ?? 0,
                    'statut' => 'planifiee',
                ]);
            }

            Reservation::create([
                'id_seance' => $seance->id_seance,
                'id_cavalier' => $data['id_cavalier'],
                'id_cheval' => $data['id_cheval'],
                'id_gestionnaire' => $gestionnaireId,
                'date_demande' => $dateTraitement,
                'date_traitement' => $dateTraitement,
                'statut' => 'confirmee',
            ]);

            DB::table('affecter')->updateOrInsert(
                [
                    'id_moniteur' => $data['id_moniteur'],
                    'id_cheval' => $data['id_cheval'],
                ],
                ['date_affectation' => $data['date_seance']],
            );
        });

        return response()->json(['ok' => true], 201);
    }

    // ---------- Cours (= séances) ----------
    public function cours()
    {
        return Seance::with(['activite', 'moniteur.utilisateur'])
            ->withCount(['reservations as inscrits_count' => fn ($q) => $q->where('statut', 'acceptee')])
            ->orderBy('date_seance')
            ->orderBy('heure_debut')
            ->get()
            ->map(fn ($s) => [
                'id' => $s->id_seance,
                'titre' => $s->activite->libelle ?? '—',
                'jour' => Carbon::parse($s->date_seance)->locale('fr')->translatedFormat('l'),
                'date' => Carbon::parse($s->date_seance)->format('Y-m-d'),
                'heure' => substr($s->heure_debut, 0, 5),
                'moniteur' => $this->nomComplet($s->moniteur?->utilisateur),
                'niveau' => 'Tous niveaux', // pas de colonne "niveau" dans la table seances
                'places' => (int) $s->capacite_max,
                'inscrits' => (int) $s->inscrits_count,
                'prix' => (float) $s->prix,
                'statut' => $s->statut,
            ])->values();
    }

    // ---------- Paiements ----------
    private function paiementJson(Paiement $p): array
    {
        $statuts = ['valide' => 'Payé', 'en_attente' => 'En attente', 'rembourse' => 'Remboursé'];

        return [
            'id' => $p->id_paiement,
            'cavalier' => $this->nomComplet($p->reservation?->cavalier?->utilisateur),
            'montant' => (float) $p->montant,
            'date' => Carbon::parse($p->date_paiement)->format('d/m/Y'),
            'statut' => $statuts[$p->statut] ?? $p->statut,
        ];
    }

    public function paiements()
    {
        return Paiement::with('reservation.cavalier.utilisateur')
            ->orderBy('date_paiement', 'desc')
            ->get()
            ->map(fn ($p) => $this->paiementJson($p))
            ->values();
    }

    public function validerPaiement($id)
    {
        $paiement = Paiement::findOrFail($id);
        $paiement->update(['statut' => 'valide']);

        return response()->json($this->paiementJson($paiement->load('reservation.cavalier.utilisateur')));
    }
}
