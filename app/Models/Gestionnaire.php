<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gestionnaire extends Model
{
    protected $table = 'gestionnaires';
    protected $primaryKey = 'id_utilisateur';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_utilisateur',
    ];

    // Appartient à un utilisateur
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }

    // Traite plusieurs réservations
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'id_gestionnaire', 'id_utilisateur');
    }
}