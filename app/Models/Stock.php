<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stock extends Model
{
    protected $fillable = [
        'livre_id',
        'salle_id',
        'etagere_id',
        'tiroir_id',
        'quantite',
        'bibliotheque_id',
    ];

    // Relations
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'livre_id');
    }

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class, 'salle_id');
    }

    public function etagere(): BelongsTo
    {
        return $this->belongsTo(Etagere::class, 'etagere_id');
    }

    public function tiroir(): BelongsTo
    {
        return $this->belongsTo(Tiroir::class, 'tiroir_id');
    }

    public function library(): BelongsTo
    {
        return $this->belongsTo(Library::class, 'bibliotheque_id');
    }
}
