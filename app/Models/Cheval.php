<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cheval extends Model
{
    use HasFactory;

    protected $table = 'chevaux';

    protected $fillable = [
        'nom',
        'race',
        'age',
        'sexe',
        'robe',
        'etat_sante',
        'disponible',
        'photo',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'age' => 'integer',
            'disponible' => 'boolean',
        ];
    }

    public function affectations(): HasMany
    {
        return $this->hasMany(Affectation::class);
    }
}