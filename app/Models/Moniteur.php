<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Moniteur extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'specialite',
        'experience',
        'telephone',
    ];

    protected function casts(): array
    {
        return [
            'experience' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function seances(): HasMany
    {
        return $this->hasMany(Seance::class);
    }
}