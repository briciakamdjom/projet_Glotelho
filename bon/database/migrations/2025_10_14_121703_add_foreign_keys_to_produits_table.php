<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécute les migrations (Ajoute les colonnes de relation).
     */
    public function up(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            // 1. Définition de la colonne type_id comme clé étrangère
            // 'foreignId' est une méthode raccourcie qui crée la colonne UNSIGNED BIGINT et la contrainte de clé étrangère.
            $table->foreignId('type_id')
                  ->nullable() // Rendre optionnel si vous voulez, mais généralement requis.
                  ->constrained('types') // Spécifie la table parente ('types')
                  ->onDelete('cascade') // OPTIONNEL : Si un type est supprimé, supprime tous les produits associés. (Attention à l'usage)
                  ->after('nom'); // Place la colonne après 'nom' (optionnel)

           
            $table->foreignId('marque_id')
                  ->nullable() // Rendre optionnel.
                  ->constrained('marques')
                  ->onDelete('cascade') 
                  ->after('type_id'); 
        });
    }

    
    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            // Supprime d'abord les contraintes de clé étrangère
            $table->dropConstrainedForeignId('type_id');
            $table->dropConstrainedForeignId('marque_id');
            
            
        });
    }
};
