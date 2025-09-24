<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tiroir extends Model
{
    protected $fillable = [
        'name',
        'etagere_id',
    ];

    // Relations
    public function etagere(): BelongsTo
    {
        return $this->belongsTo(Etagere::class, 'etagere_id');
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class, 'tiroir_id');
    }
}
