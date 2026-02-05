<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('creances', function (Blueprint $table) {
            $table->unsignedBigInteger('garantie_id')->nullable(); // ou pas nullable selon ton besoin
        
            $table->foreign('garantie_id')
                  ->references('id')
                  ->on('garanties')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('creances', function (Blueprint $table) {
            // Supprimer la contrainte
            $table->dropForeign(['garantie_id']);

            // Supprimer les colonnes
            $table->dropColumn([
                'garantie_id',
                'nombre_tranche',
                'id_premier_paiement',
                'date_debut',
                'date_echeance',
                'date_premier_paiement',
            ]);
        });
    }
};
