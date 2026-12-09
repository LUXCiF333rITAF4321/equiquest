<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Utilisateur;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    // Afficher le formulaire d'inscription
    public function showRegister()
    {
        return view('register');
    }

    // Inscription d'un Cavalier
    public function register(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:50',
            'prenom' => 'required|string|max:50',
            'email' => [
                'required',
                'email',
                'regex:/^[A-Za-z0-9._%+-]+@gmail\.com$/i',
                'unique:utilisateurs,email',
            ],
            'password' => 'required|string|min:8',
        ]);

        $utilisateur = Utilisateur::create([
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'mot_de_passe_hash' => Hash::make($data['password']),
            'role' => 'cavalier',
        ]);

        return redirect('/login')->with(
            'success',
            'Votre compte a été créé avec succès. Vous pouvez maintenant vous connecter.'
        );
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (!Auth::attempt($data)) {
            return back()
                ->withErrors(['email' => 'Email ou mot de passe incorrect.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        if (Auth::user()->role === 'gestionnaire') {
            return redirect('/gestionnaire/dashboard');
        }

        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}