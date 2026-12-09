<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cavalier;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    private function payload(Utilisateur $u): array
    {
        return [
            'id' => (string) $u->id_utilisateur,
            'email' => $u->email,
            'role' => $u->role,
            'nom' => trim($u->prenom . ' ' . $u->nom),
        ];
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'nullable|string',
        ]);

        $user = Utilisateur::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->mot_de_passe_hash)) {
            return response()->json(['message' => 'Email ou mot de passe incorrect.'], 422);
        }

        // Accès désactivé par le gestionnaire
        if ($user->actif !== null && !$user->actif) {
            return response()->json(['message' => 'Ce compte est désactivé. Contactez le gestionnaire.'], 403);
        }

        // Le formulaire React envoie un rôle : on vérifie qu'il correspond au compte
        if (!empty($data['role']) && $data['role'] !== $user->role) {
            return response()->json(['message' => "Ce compte n'est pas un compte {$data['role']}."], 403);
        }

        return response()->json([
            'token' => $user->createToken('react')->plainTextToken,
            'user' => $this->payload($user),
        ]);
    }

    // Création de compte (page de connexion) : toujours un compte CAVALIER.
    // Les comptes gestionnaire / moniteur ne se créent jamais ici.
    public function register(Request $request)
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'prenom' => 'required|string|max:50',
            'nom' => 'required|string|max:50',
            'email' => ['required', 'email', 'max:100', 'ends_with:@gmail.com', 'unique:utilisateurs,email'],
            'password' => 'required|string|min:8|max:100',
        ], [
            'email.ends_with' => "L'email doit se terminer par @gmail.com.",
            'email.unique' => 'Cet email est déjà utilisé.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
        ]);

        $user = DB::transaction(function () use ($data) {
            $u = Utilisateur::create([
                'prenom' => trim($data['prenom']),
                'nom' => trim($data['nom']),
                'email' => $data['email'],
                'mot_de_passe_hash' => Hash::make($data['password']),
                'role' => 'cavalier', // rôle imposé par le serveur
            ]);

            Cavalier::create([
                'id_utilisateur' => $u->id_utilisateur,
                'niveau' => 'Débutant', // niveau par défaut (modifiable plus tard)
            ]);

            return $u;
        });

        return response()->json([
            'token' => $user->createToken('react')->plainTextToken,
            'user' => $this->payload($user),
        ], 201);
    }

    public function me(Request $request)
    {
        return response()->json($this->payload($request->user()));
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['ok' => true]);
    }
}
