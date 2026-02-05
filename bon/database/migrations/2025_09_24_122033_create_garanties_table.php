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
        Schema::create('garanties', function (Blueprint $table) {
            $table->id();

            // Relation
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Champs
            $table->string('type'); // Ex: 'normale', 'prolongée'
            $table->decimal('montant', 10, 2);
            $table->string('temps_de_validite'); // Ex: '1 an', '6 mois'
            $table->string('statut')->default('active'); // Ex: 'active', 'expirée', 'annulée'

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('garanties');
    }
};