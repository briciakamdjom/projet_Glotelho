<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rapport extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'score',
        'montant_impaye',
        'nombre_paiement_retard',
        'date_dernier_paiement',
        'client_id'
    ];

    /**
     * Get the client that owns the rapport.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}