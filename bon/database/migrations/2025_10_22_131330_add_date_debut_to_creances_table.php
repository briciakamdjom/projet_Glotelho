<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('creances', function (Blueprint $table) {
            $table->date('date_debut')->nullable(); // ou ->notNullable() selon ton besoin
        });
    }
    
    public function down()
    {
        Schema::table('creances', function (Blueprint $table) {
            $table->dropColumn('date_debut');
        });
    }
    
};
