<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activite extends Model
{
    protected $table = 'activites';
    protected $primaryKey = 'id_activite';
    public $timestamps = false;

    protected $fillable = [
        'libelle',
    ];

    // Regroupe plusieurs séances
    public function seances()
    {
        return $this->hasMany(Seance::class, 'id_activite', 'id_activite');
    }
}