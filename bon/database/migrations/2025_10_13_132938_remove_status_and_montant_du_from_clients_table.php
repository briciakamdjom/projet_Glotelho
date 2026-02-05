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
        Schema::table('clients', function (Blueprint $table) {
            // Supprime les deux colonnes spécifiées
            $table->dropColumn('statut');
            $table->dropColumn('montant_du');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            // Recrée les colonnes pour la "rollback" (annulation)
            // Assurez-vous d'utiliser les types et contraintes originaux !

            // Exemple pour 'statut' (en supposant que c'était une chaîne de caractères)
            $table->string('statut')->default('actif');

            // Exemple pour 'montant_du' (en supposant que c'était un décimal)
            $table->decimal('montant_du', 10, 2)->default(0.00)->after('statut'); 
            
            // Remplacez les types de données ci-dessus par ceux qui étaient réellement utilisés.
        });
    }
};