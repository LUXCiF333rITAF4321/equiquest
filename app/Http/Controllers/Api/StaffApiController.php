<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Moniteur;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Comptes du personnel (réservé au gestionnaire).
 * - le gestionnaire crée des comptes MONITEUR (email @equigest.com)
 * - il n'existe qu'un seul gestionnaire (l'admin), créé en base : jamais depuis ici.
 */
class StaffApiController extends Controller
{
    private function json(Utilisateur $u, int $moiId): array
    {
        return [
            'id' => $u->id_utilisateur,
            'nom' => trim($u->prenom . ' ' . $u->nom),
            'email' => $u->email,
            'role' => $u->role,
            'actif' => $u->actif === null ? true : (bool) $u->actif,
            'moi' => (int) $u->id_utilisateur === $moiId,
        ];
    }

    public function index(Request $request)
    {
        $moi = (int) $request->user()->id_utilisateur;

        return Utilisateur::whereIn('role', ['gestionnaire', 'moniteur'])
            ->orderBy('role')
            ->orderBy('nom')
            ->get()
            ->map(fn ($u) => $this->json($u, $moi))
            ->values();
    }

    public function store(Request $request)
    {
        if ($request->input('role') === 'gestionnaire') {
            return response()->json([
                'message' => "Il n'existe qu'un seul compte gestionnaire (l'admin).",
            ], 422);
        }

        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'nom' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:100', 'ends_with:@equigest.com', 'unique:utilisateurs,email'],
            'password' => 'required|string|min:6|max:100',
        ], [
            'email.ends_with' => "L'email doit se terminer par @equigest.com",
            'email.unique' => 'Cet email est déjà utilisé.',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caractères.',
        ]);

        $parts = explode(' ', trim($data['nom']), 2);

        $u = DB::transaction(function () use ($data, $parts) {
            $u = Utilisateur::create([
                'prenom' => mb_substr($parts[0], 0, 50),
                'nom' => mb_substr($parts[1] ?? '', 0, 50),
                'email' => $data['email'],
                'mot_de_passe_hash' => Hash::make($data['password']),
                'role' => 'moniteur', // rôle imposé par le serveur
            ]);

            Moniteur::create([
                'id_utilisateur' => $u->id_utilisateur,
                'specialite' => 'Général',
            ]);

            return $u;
        });

        return response()->json($this->json($u->fresh(), (int) $request->user()->id_utilisateur), 201);
    }

    // Active / désactive l'accès d'un moniteur (l'admin ne peut pas être modifié ici)
    public function update(Request $request, $id)
    {
        $data = $request->validate(['actif' => 'required|boolean']);

        $cible = Utilisateur::where('role', 'moniteur')->findOrFail($id);
        $cible->actif = (bool) $data['actif'];
        $cible->save();

        if (!$cible->actif) {
            $cible->tokens()->delete(); // coupe ses sessions en cours
        }

        return response()->json($this->json($cible->fresh(), (int) $request->user()->id_utilisateur));
    }
}
