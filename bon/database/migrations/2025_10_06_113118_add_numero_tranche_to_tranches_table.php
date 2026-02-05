<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tranches', function (Blueprint $table) {
            $table->string('numero_tranche')->after('client_id'); // ou autre colonne de référence
        });
    }

    public function down()
    {
        Schema::table('tranches', function (Blueprint $table) {
            $table->dropColumn('numero_tranche');
        });
    }
};
