<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('creances', function (Blueprint $table) {
            $table->unsignedBigInteger('id_premier_paiement')->nullable();
    
           
        });
    }
    
    public function down()
    {
        Schema::table('creances', function (Blueprint $table) {
            $table->dropColumn('id_premier_paiement');
        });
    }
    
};
