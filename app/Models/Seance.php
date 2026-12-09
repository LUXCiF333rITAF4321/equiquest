<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seance extends Model
{
    protected $table = 'seances';
    protected $primaryKey = 'id_seance';
    public $timestamps = false;

    protected $fillable = [
        'date_seance',
        'heure_debut',
        'heure_fin',
        'capacite_max',
        'prix',
        'statut',
        'id_activite',
        'id_moniteur',
    ];

    // Appartient à une activité
    public function activite()
    {
        return $this->belongsTo(Activite::class, 'id_activite', 'id_activite');
    }

    // Encadrée par un moniteur
    public function moniteur()
    {
        return $this->belongsTo(Moniteur::class, 'id_moniteur', 'id_utilisateur');
    }

    // Reçoit plusieurs réservations
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'id_seance', 'id_seance');
    }
}