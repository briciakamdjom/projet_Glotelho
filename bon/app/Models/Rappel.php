<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rappel extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'date_rappel',
        'type',
        'contenu',
        'statut',
        'creance_id'
    ];

    /**
     * Get the creance that owns the rappel.
     */
    public function creance(): BelongsTo
    {
        return $this->belongsTo(Creance::class);
    }
}