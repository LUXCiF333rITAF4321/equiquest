<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $table = 'paiements';
    protected $primaryKey = 'id_paiement';
    public $timestamps = false;

    protected $fillable = [
        'montant',
        'date_paiement',
        'statut',
        'id_reservation',
    ];

    // Rattaché à une réservation
    public function reservation()
    {
        return $this->belongsTo(Reservation::class, 'id_reservation', 'id_reservation');
    }
}