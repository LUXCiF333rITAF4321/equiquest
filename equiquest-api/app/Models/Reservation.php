<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'cavalier_id', 'seance_id', 'cheval_id', 'gestionnaire_id',
        'statut', 'date_traitement', 'motif_refus'
    ];

    public function cavalier()
    {
        return $this->belongsTo(User::class, 'cavalier_id');
    }

    public function seance()
    {
        return $this->belongsTo(Seance::class);
    }

    public function cheval()
    {
        return $this->belongsTo(Cheval::class);
    }

    public function gestionnaire()
    {
        return $this->belongsTo(User::class, 'gestionnaire_id');
    }

    public function paiement()
    {
        return $this->hasOne(Paiement::class);
    }
}
