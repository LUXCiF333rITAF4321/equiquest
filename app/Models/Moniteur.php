<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Moniteur extends Model
{
    protected $table = 'moniteurs';
    protected $primaryKey = 'id_utilisateur';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_utilisateur',
        'specialite',
    ];

    // Appartient à un utilisateur
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }

    // Anime plusieurs séances
    public function seances()
    {
        return $this->hasMany(Seance::class, 'id_moniteur', 'id_utilisateur');
    }

    // Relation N-N avec les chevaux via la table affecter
    public function chevaux()
    {
        return $this->belongsToMany(Cheval::class, 'affecter', 'id_moniteur', 'id_cheval')
                    ->withPivot('date_affectation');
    }
}