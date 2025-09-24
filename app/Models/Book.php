<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'gender',
        'house',
        'description',
        'pdf_path',
        'bibliotheque_id',
    ];

    // Relations
    public function library(): BelongsTo
    {
        return $this->belongsTo(Library::class, 'bibliotheque_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'categorie_livres', 'livre_id', 'categorie_id');
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class, 'livre_id');
    }

    public function bookloans(): HasMany
    {
        return $this->hasMany(Bookloan::class, 'livre_id');
    }
}
