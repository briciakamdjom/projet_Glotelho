<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tranche extends Model
{
    use HasFactory;

    // Colonnes autorisées à l'insertion/modification
    protected $fillable = [
        'creance_id',
        'somme',
        'date_echeance',
        'client_id',
        'numero_tranche',
    ];

    /**
     * Relation : Une tranche appartient à une créance
     */
    public function creance()
    {
        return $this->belongsTo(Creance::class);
    }

    /**
     * Relation : Une tranche appartient à un client
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
