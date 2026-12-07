<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'telephone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6|confirmed',
            'niveau_galop' => 'nullable|string|max:50',
        ]);

        $user = User::create([
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'telephone' => $data['telephone'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => 'Cavalier',
            'niveau_galop' => $data['niveau_galop'] ?? 'Débutant',
            'statut' => 'actif',
        ]);

        $token = $user->createToken('equiquest-token')->plainTextToken;

        return response()->json([
            'message' => 'Inscription réussie.',
            'user' => $user,
            'role' => $user->role,
            'token' => $token,
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Identifiants incorrects.'], 401);
        }

        if ($user->statut !== 'actif') {
            return response()->json(['message' => 'Votre compte est désactivé.'], 403);
        }

        $token = $user->createToken('equiquest-token')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie.',
            'user' => $user,
            'role' => $user->role,
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Déconnexion réussie.']);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        $code = (string) random_int(100000, 999999);

        DB::table('password_reset_codes')->insert([
            'email' => $request->email,
            'code_hash' => Hash::make($code),
            'tentatives' => 0,
            'expires_at' => Carbon::now()->addMinutes(10),
            'used' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // En production : envoyer $code par e-mail transactionnel (Mail::to(...))
        return response()->json([
            'message' => 'Code de réinitialisation envoyé par e-mail (valable 10 minutes).',
            'debug_code_dev_only' => $code,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|exists:users,email',
            'code' => 'required|digits:6',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $record = DB::table('password_reset_codes')
            ->where('email', $data['email'])
            ->where('used', false)
            ->orderByDesc('id')
            ->first();

        if (!$record || Carbon::parse($record->expires_at)->isPast()) {
            return response()->json(['message' => 'Code expiré ou inexistant.'], 422);
        }

        if ($record->tentatives >= 5) {
            return response()->json(['message' => 'Nombre maximum de tentatives atteint (5).'], 429);
        }

        if (!Hash::check($data['code'], $record->code_hash)) {
            DB::table('password_reset_codes')->where('id', $record->id)->increment('tentatives');
            return response()->json(['message' => 'Code incorrect.'], 422);
        }

        DB::table('password_reset_codes')->where('id', $record->id)->update(['used' => true]);

        User::where('email', $data['email'])->update([
            'password' => Hash::make($data['password']),
        ]);

        return response()->json(['message' => 'Mot de passe mis à jour avec succès.']);
    }
}
