<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscriber extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'status',
        'bibliotheque_id',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    // Relations
    public function library(): BelongsTo
    {
        return $this->belongsTo(Library::class, 'bibliotheque_id');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class, 'subscriber_id');
    }

    public function penalties()
    {
        return $this->hasMany(\App\Models\Penalty::class, 'subscriber_id');
    }
}
