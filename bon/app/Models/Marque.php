<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany; 

class Marque extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'type_id' 
    ];
    
   
    public function type(): BelongsTo 
    {
        return $this->belongsTo(Type::class);
    }
    
    public function produits(): HasMany 
    {
        return $this->hasMany(Produit::class);
    }
}
