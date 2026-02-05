<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécute les migrations (Ajout de la colonne).
     */
    public function up(): void
    {
        
        Schema::table('types', function (Blueprint $table) {
           
            $table->text('description')->nullable()->after('nom'); 
            
        });
    }

    /**
     * Annule les migrations (Suppression de la colonne).
     */
    public function down(): void
    {
       
        Schema::table('types', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};