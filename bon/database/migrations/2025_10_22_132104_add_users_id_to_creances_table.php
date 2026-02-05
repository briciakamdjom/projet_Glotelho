<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void // Ajout du typehint ': void' par convention
    {
        Schema::table('creances', function (Blueprint $table) {
            $table->unsignedBigInteger('users_id');

            // Ajout de la contrainte de clé étrangère
            $table->foreign('users_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('creances', function (Blueprint $table) {
            
            // 1. SUPPRIMER LA CONTRAINTE DE CLÉ ÉTRANGÈRE
            // La convention de nommage de Laravel est généralement table_colonne_foreign
            $table->dropForeign(['users_id']); 
            
            // 2. SUPPRIMER LA COLONNE
            $table->dropColumn('users_id');
        });
    }
};