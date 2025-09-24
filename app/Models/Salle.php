<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Salle extends Model
{
    protected $fillable = [
        'name',
        'bibliotheque_id',
    ];

    // Relations
    public function library(): BelongsTo
    {
        return $this->belongsTo(Library::class, 'bibliotheque_id');
    }

    public function etageres(): HasMany
    {
        return $this->hasMany(Etagere::class, 'salle_id');
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class, 'salle_id');
    }
}
