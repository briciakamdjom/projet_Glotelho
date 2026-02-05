<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Creance extends Model
{
    use HasFactory; // Ajouté pour permettre l'utilisation des factories

    protected $fillable = [
        'montant',
        'date_echeance',
        'date_premier_paiement',
        'date_debut',
        'statut',
        'id_premier_paiement',
        'garantie_id',
        'users_id',
        'client_id',
        'produit_id',
        'is_complete', 
        'nombre_tranche', 
    ];

    // ------------------- RELATIONS -------------------

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    public function garantie(): BelongsTo
    {
        // Ajouté : basé sur 'garantie_id' dans $fillable
        return $this->belongsTo(Garantie::class);
    }

    public function user(): BelongsTo
    {
        // Ajouté : basé sur 'users_id' dans $fillable
        // Note: Assurez-vous que la clé étrangère est bien 'users_id' et non 'user_id'
        return $this->belongsTo(User::class, 'users_id');
    }
    
    // Rétabli : Cette relation est OBLIGATOIRE car les méthodes ci-dessous (totalPaye, isSoldee)
    // l'appellent via $this->paiements(). Sans elle, vous aurez une erreur de méthode non définie.
    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class);
    }

    public function rappels(): HasMany
    {
        return $this->hasMany(Rappel::class);
    }

    // ------------------- ACCESSEUR (STATUS DYNAMIQUE) -------------------

    // ------------------- LOGIQUE MÉTIER -------------------

    // Créance totalement payée ?
    
    public function isSoldee(): bool
    {
        return $this->totalPaye() >= $this->montant;
    }

    // Payée ? (statut ou total payé)
    public function isPayee(): bool
    {
        return $this->statut === 'payée' || $this->isSoldee();
    }

    // Retard modéré : 1 à 15 jours
    public function estEnRetardModere(): bool
    {
        $retard = $this->nombreJoursDeRetard();
        return $retard >= 1 && $retard <= 15;
    }

    // Retard sévère : plus de 15 jours
    public function estEnRetardSevere(): bool
    {
        return $this->nombreJoursDeRetard() > 15;
    }

    // Calcul des jours de retard
    public function nombreJoursDeRetard(): int
    {
        // Si la créance est déjà payée/soldée, il n'y a pas de retard comptabilisé
        if ($this->isPayee()) {
            return 0;
        }

        $today = Carbon::today();
        $echeance = Carbon::parse($this->date_echeance);

        // Si la date d'aujourd'hui est après la date d'échéance, calculer la différence
        return $today->greaterThan($echeance)
            ? $today->diffInDays($echeance)
            : 0;
    }

    // Paiements réguliers ? (pas de retard, mais non soldé)
    public function paiementsReguliers(): bool
    {
        return $this->nombreJoursDeRetard() === 0 // N'est pas en retard
            && !$this->isSoldee(); // N'est pas encore soldée
    }

    // Total payé (suppose que tu as un champ montant dans chaque paiement)
    public function totalPaye(): float
    {
        // Nécessite la relation paiements()
        return $this->paiements()->sum('montant_paye') ?? 0.00;
    }
}
