<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    protected $fillable = [
        'reference',
        'subscriber_id',
        'loan_date',
        'bibliotheque_id',
    ];

    protected $casts = [
        'loan_date' => 'date',
    ];

    // Relations
    public function subscriber(): BelongsTo
    {
        return $this->belongsTo(Subscriber::class, 'subscriber_id');
    }

    public function library(): BelongsTo
    {
        return $this->belongsTo(Library::class, 'bibliotheque_id');
    }

    public function bookloans(): HasMany
    {
        return $this->hasMany(Bookloan::class, 'loan_id');
    }
}
