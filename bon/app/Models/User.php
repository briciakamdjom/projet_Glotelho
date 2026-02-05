<?php

namespace App\Models;

// NOUVEL IMPORT NÉCESSAIRE pour définir la relation
use App\Models\Client; 

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; 

class User extends Authenticatable
{
    /** @use  HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens; 

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    
    public function clients()
    {
        return $this->hasMany(Client::class);
    }
    public function garanties()
    {
        return $this->hasMany(Garantie::class);
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }

    public function creances()
    {
        return $this->hasMany(Creance::class);
    }
}