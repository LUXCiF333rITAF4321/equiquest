<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $table = 'reservations';
    protected $primaryKey = 'id_reservation';
    public $timestamps = false;

    protected $fillable = [
        'date_demande',
        'message',
        'statut',
        'date_traitement',
        'id_seance',
        'id_cavalier',
        'id_cheval',
        'id_gestionnaire',
    ];

    // Liée à une séance
    public function seance()
    {
        return $this->belongsTo(Seance::class, 'id_seance', 'id_seance');
    }

    // Faite par un cavalier
    public function cavalier()
    {
        return $this->belongsTo(Cavalier::class, 'id_cavalier', 'id_utilisateur');
    }

    // Cheval attribué (optionnel)
    public function cheval()
    {
        return $this->belongsTo(Cheval::class, 'id_cheval', 'id_cheval');
    }

    // Validée ou refusée par un gestionnaire (optionnel)
    public function gestionnaire()
    {
        return $this->belongsTo(Gestionnaire::class, 'id_gestionnaire', 'id_utilisateur');
    }

    // Possède un ou plusieurs paiements
    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'id_reservation', 'id_reservation');
    }
}