<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bookloan extends Model
{
    protected $fillable = [
        'loan_id',
        'categorie_id',
        'livre_id',
        'return_date',
        'official_return_date',
        'penality',
        'official_penality',
        'quantity',
        'bibliotheque_id',
    ];

    protected $casts = [
        'return_date' => 'date',
        'official_return_date' => 'date',
        'penality' => 'decimal:2',
        'official_penality' => 'decimal:2',
    ];

    // Relations
    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class, 'loan_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'categorie_id');
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'livre_id');
    }

    public function library(): BelongsTo
    {
        return $this->belongsTo(Library::class, 'bibliotheque_id');
    }
}
