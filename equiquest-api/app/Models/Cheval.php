<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cheval extends Model
{
    protected $table = 'chevaux';

    protected $fillable = ['nom', 'race', 'age', 'niveau_requis', 'statut'];

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'cheval_id');
    }
}
