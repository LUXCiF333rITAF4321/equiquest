<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Utilisateur extends Authenticatable
{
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

    // Indique à Laravel quelle colonne contient le mot de passe
    public function getAuthPassword()
    {
        return $this->mot_de_passe_hash;
    }

    // Relations 1-1 vers les rôles spécialisés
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

    // Relation 1-N vers les codes de réinitialisation
    public function codeResets()
    {
        return $this->hasMany(CodeReset::class, 'id_utilisateur', 'id_utilisateur');
    }
}