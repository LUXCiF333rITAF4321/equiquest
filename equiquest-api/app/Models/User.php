<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
    'nom',
    'prenom',
    'email',
    'telephone',
    'password',
    'role',
    'niveau_galop',
    'specialite',
    'statut',
];

    protected $hidden = ['password'];

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'cavalier_id');
    }

    public function seancesAnimees()
    {
        return $this->hasMany(Seance::class, 'moniteur_id');
    }
}
