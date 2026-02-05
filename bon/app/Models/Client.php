<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nom',
        'contact',
        'score',
        'user_id'
    ];

    /**
     * Get the user that owns the client.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the creances for the client.
     */
    public function creances(): HasMany
    {
        return $this->hasMany(Creance::class);
    }

    /**
     * Get the rapports for the client.
     */
    public function rapports(): HasMany
    {
        return $this->hasMany(Rapport::class);
    }


public function garanties()
{
    // Relation One-to-Many : Has Many
    return $this->hasMany(Garantie::class);
}
}