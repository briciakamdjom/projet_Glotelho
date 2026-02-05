<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Relations\HasMany; // <-- AJOUT DE L'IMPORTATION

class Type extends Model
{
    use HasFactory;
    
    // Champs autorisés pour l'assignation de masse (Mass Assignment)
    protected $fillable = [
        'nom',
        'description'
    ];
    
    public function marques(): HasMany 
    {
        return $this->hasMany(Marque::class); 
    }

    
    public function produits(): HasMany
    {
        return $this->hasMany(Produit::class);
    }
}
