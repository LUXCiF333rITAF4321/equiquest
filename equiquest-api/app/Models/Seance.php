<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seance extends Model
{
    protected $fillable = [
        'activite_id', 'moniteur_id', 'date_seance',
        'heure_debut', 'heure_fin', 'niveau_requis', 'capacite_max', 'statut'
    ];

    protected $appends = ['places_restantes'];

    public function activite()
    {
        return $this->belongsTo(Activite::class);
    }

    public function moniteur()
    {
        return $this->belongsTo(User::class, 'moniteur_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function getPlacesRestantesAttribute(): int
    {
        $acceptees = $this->reservations()->where('statut', 'acceptee')->count();
        return max(0, $this->capacite_max - $acceptees);
    }
}
