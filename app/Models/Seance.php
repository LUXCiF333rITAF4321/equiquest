<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seance extends Model
{
    use HasFactory;

    protected $fillable = [
        'moniteur_id',
        'titre',
        'description',
        'type_activite',
        'niveau_requis',
        'date_seance',
        'heure_debut',
        'duree',
        'capacite',
        'tarif',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_seance' => 'date',
            'duree' => 'integer',
            'capacite' => 'integer',
            'tarif' => 'decimal:2',
        ];
    }

    public function moniteur(): BelongsTo
    {
        return $this->belongsTo(Moniteur::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}