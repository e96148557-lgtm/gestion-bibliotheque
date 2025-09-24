<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Category extends Model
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

    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class, 'categorie_livres', 'categorie_id', 'livre_id');
    }
}
