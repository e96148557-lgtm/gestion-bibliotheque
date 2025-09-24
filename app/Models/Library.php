<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Library extends Model
{
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    // Relations
    public function books(): HasMany
    {
        return $this->hasMany(Book::class, 'bibliotheque_id');
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class, 'bibliotheque_id');
    }

    public function salles(): HasMany
    {
        return $this->hasMany(Salle::class, 'bibliotheque_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'bibliotheque_id');
    }

    public function subscribers(): HasMany
    {
        return $this->hasMany(Subscriber::class, 'bibliotheque_id');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class, 'bibliotheque_id');
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class, 'bibliotheque_id');
    }
}
