<?php

namespace App\Console\Commands;

use App\Models\Gestionnaire;
use App\Models\Utilisateur;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Définit l'UNIQUE compte admin (gestionnaire) directement dans la base.
 *
 * Usage : php artisan admin:definir "monadmin@equigest.com" "MotDePasse2026"
 */
class DefinirAdmin extends Command
{
    protected $signature = 'admin:definir {email} {password}';

    protected $description = "Définit l'unique compte gestionnaire (admin) : email @equigest.com + mot de passe";

    public function handle(): int
    {
        $email = strtolower(trim($this->argument('email')));
        $password = (string) $this->argument('password');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_ends_with($email, '@equigest.com')) {
            $this->error("L'email de l'admin doit se terminer par @equigest.com");
            return self::FAILURE;
        }

        if (strlen($password) < 8) {
            $this->error('Le mot de passe doit contenir au moins 8 caractères.');
            return self::FAILURE;
        }

        // L'email ne doit pas déjà appartenir à un compte qui n'est pas gestionnaire
        $pris = Utilisateur::where('email', $email)->where('role', '!=', 'gestionnaire')->exists();
        if ($pris) {
            $this->error('Cet email est déjà utilisé par un autre compte.');
            return self::FAILURE;
        }

        DB::transaction(function () use ($email, $password) {
            $admin = Utilisateur::where('role', 'gestionnaire')->orderBy('id_utilisateur')->first();

            if ($admin) {
                // On modifie l'admin existant (ses réservations/données restent liées)
                $admin->update([
                    'email' => $email,
                    'mot_de_passe_hash' => Hash::make($password),
                ]);
                $admin->tokens()->delete(); // déconnecte les anciennes sessions
            } else {
                $admin = Utilisateur::create([
                    'nom' => 'EquiQuest',
                    'prenom' => 'Admin',
                    'email' => $email,
                    'mot_de_passe_hash' => Hash::make($password),
                    'role' => 'gestionnaire',
                ]);
                Gestionnaire::create(['id_utilisateur' => $admin->id_utilisateur]);
            }
        });

        $this->info("Compte admin défini : {$email}");

        $nb = Utilisateur::where('role', 'gestionnaire')->count();
        if ($nb > 1) {
            $this->warn("Attention : il y a {$nb} comptes gestionnaire en base (un seul est attendu).");
        }

        return self::SUCCESS;
    }
}
