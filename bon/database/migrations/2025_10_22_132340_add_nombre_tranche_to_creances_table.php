<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('creances', function (Blueprint $table) {
            $table->integer('nombre_tranche')->default(1); 
        });
    }
    
    public function down()
    {
        Schema::table('creances', function (Blueprint $table) {
            $table->dropColumn('nombre_tranche');
        });
    }
    
};
