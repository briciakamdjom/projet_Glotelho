<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Recouvrement extends Model
{
    use HasFactory;

    // Colonnes que l'on peut remplir via create() ou update()
    protected $fillable = [
        'creance_id',
        'paiement_id',
        'tranche_id',
        'user_id',
        'date',
    ];

    /**
     * Une recouvrement appartient à une créance
     */
    public function creance()
    {
        return $this->belongsTo(Creance::class);
    }

    /**
     * Une recouvrement appartient à un paiement
     */
    public function paiement()
    {
        return $this->belongsTo(Paiement::class);
    }

    /**
     * Une recouvrement appartient à une tranche
     */
    public function tranche()
    {
        return $this->belongsTo(Tranche::class);
    }

    /**
     * Une recouvrement est réalisé par un utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
