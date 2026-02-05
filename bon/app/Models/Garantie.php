<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Garantie extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'type',
        'montant',
        'temps_de_validite',
        'statut',
        'user_id',
        'client_id'
    ];

    /**
     * Get the user that owns the garantie.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function creances()
    {
        return $this->hasMany(Creance::class);
    }

    public function client()
{
    
    return $this->belongsTo(Client::class);
}
}