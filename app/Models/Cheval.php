<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cheval extends Model
{
    protected $table = 'chevaux';
    protected $primaryKey = 'id_cheval';
    public $timestamps = false;

    protected $fillable = [
        'nom',
        'race',
        'robe',
        'statut',
    ];

    // Peut être attribué à plusieurs réservations
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'id_cheval', 'id_cheval');
    }

    // Relation N-N avec les moniteurs via la table affecter
    public function moniteurs()
    {
        return $this->belongsToMany(Moniteur::class, 'affecter', 'id_cheval', 'id_moniteur')
                    ->withPivot('date_affectation');
    }
}