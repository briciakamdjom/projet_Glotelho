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
        Schema::create('rapports', function (Blueprint $table) {
            $table->id();
            
            // Relation
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            
            // Champs
            $table->integer('score');
            $table->decimal('montant_impaye', 10, 2)->default(0.00);
            $table->integer('nombre_paiement_retard')->default(0);
            $table->date('date_dernier_paiement')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rapports');
    }
};