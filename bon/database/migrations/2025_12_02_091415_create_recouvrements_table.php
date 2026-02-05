<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécute les migrations (création de la table).
     */
    public function up(): void
    {
        Schema::create('recouvrements', function (Blueprint $table) {
            // Clé Primaire : ID auto-incrémenté
            $table->id();

            // Clés Étrangères (Foreign Keys)
            
            // 1. id_creance (Lien vers la table 'creances')
            $table->foreignId('id_creance')
                  ->constrained('creances') // Assurez-vous que la table 'creances' existe
                  ->onDelete('cascade');    // Supprime les recouvrements si la créance est supprimée
            
            // 2. id_paiement (Lien vers la table 'paiements')
            $table->foreignId('id_paiement')
                  ->constrained('paiements') // Assurez-vous que la table 'paiements' existe
                  ->onDelete('cascade');
            
            // 3. id_tranche (Lien vers la table 'tranches')
            $table->foreignId('id_tranche')
                  ->constrained('tranches') // Assurez-vous que la table 'tranches' existe
                  ->onDelete('cascade');
            
            // 4. id_user (Lien vers la table 'users' - l'utilisateur qui a effectué le recouvrement)
            $table->foreignId('id_user')
                  ->constrained('users') // La table par défaut pour les utilisateurs
                  ->onDelete('restrict'); // Empêche de supprimer un utilisateur s'il a des recouvrements liés
            
            // Colonne de Données
            $table->date('date');
            
            // Colonnes de Temps (created_at et updated_at)
            $table->timestamps();
            
            // (Optionnel) Ajout d'une colonne de montant pour le recouvrement
            // $table->decimal('montant', 10, 2);
        });
    }

    /**
     * Annule les migrations (suppression de la table).
     */
    public function down(): void
    {
        Schema::dropIfExists('recouvrements');
    }
};