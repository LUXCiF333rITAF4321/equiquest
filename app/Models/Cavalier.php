<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cavalier extends Model
{
    protected $table = 'cavaliers';
    protected $primaryKey = 'id_utilisateur';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_utilisateur',
        'date_naissance',
        'niveau',
        'telephone',
        'forfait',
    ];

    // Appartient à un utilisateur
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }

    // Possède plusieurs réservations
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'id_cavalier', 'id_utilisateur');
    }
}