<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activite extends Model
{
    protected $fillable = ['libelle', 'description', 'tarif_mad'];

    public function seances()
    {
        return $this->hasMany(Seance::class);
    }
}
