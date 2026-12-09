<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Utilisateur extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'utilisateurs';
    protected $primaryKey = 'id_utilisateur';
    public $timestamps = false;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'mot_de_passe_hash',
        'role',
    ];

    protected $hidden = [
        'mot_de_passe_hash',
    ];

    // Colonne contenant le mot de passe
    public function getAuthPassword()
    {
        return $this->mot_de_passe_hash;
    }

    // Relations avec les rôles spécialisés
    public function cavalier()
    {
        return $this->hasOne(Cavalier::class, 'id_utilisateur', 'id_utilisateur');
    }

    public function moniteur()
    {
        return $this->hasOne(Moniteur::class, 'id_utilisateur', 'id_utilisateur');
    }

    public function gestionnaire()
    {
        return $this->hasOne(Gestionnaire::class, 'id_utilisateur', 'id_utilisateur');
    }

    // Codes de réinitialisation
    public function codeResets()
    {
        return $this->hasMany(CodeReset::class, 'id_utilisateur', 'id_utilisateur');
    }
}

