<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CodeReset extends Model
{
    protected $table = 'code_resets';
    protected $primaryKey = 'id_code';
    public $timestamps = false;

    protected $fillable = [
        'code_hache',
        'date_expiration',
        'nb_essais',
        'date_utilisation',
        'id_utilisateur',
    ];

    // Appartient à un utilisateur
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
}