<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produit extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nom',
        'prix',
        'type_id',
        'marque_id',
    ];

    /**
     * Get the creances for the product.
     */
    public function creances(): HasMany
    {
        return $this->hasMany(Creance::class);
    }

    public function type()
   {
       return $this->belongsTo(Type::class);
   }

   public function marque()
   {
       return $this->belongsTo(Marque::class);
   }
}