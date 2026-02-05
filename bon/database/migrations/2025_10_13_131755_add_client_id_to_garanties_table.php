<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('garanties', function (Blueprint $table) {
            // Ajoute la colonne 'client_id' comme clé étrangère,
            // en utilisant la convention Laravel 'nom_du_modele_au_singulier_id'
            // et s'assurant qu'elle est du même type que l'ID de la table 'clients'
            $table->foreignId('client_id')
                  ->constrained('clients') // Assurez-vous que le nom de votre table client est correct ('clients')
                  ->onDelete('cascade'); // Optionnel : si le client est supprimé, toutes ses garanties le sont aussi
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('garanties', function (Blueprint $table) {
            // Important : supprimer la contrainte avant de supprimer la colonne
            $table->dropForeign(['client_id']);
            $table->dropColumn('client_id');
        });
    }
};