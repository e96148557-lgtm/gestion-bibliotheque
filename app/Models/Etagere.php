<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Etagere extends Model
{
    protected $fillable = [
        'name',
        'salle_id',
    ];

    // Relations
    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class, 'salle_id');
    }

    public function tiroirs(): HasMany
    {
        return $this->hasMany(Tiroir::class, 'etagere_id');
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class, 'etagere_id');
    }
}
