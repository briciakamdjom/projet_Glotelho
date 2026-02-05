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
        Schema::create('rappels', function (Blueprint $table) {
            $table->id();

            // Relation
            $table->foreignId('creance_id')->constrained('creances')->onDelete('cascade');

            // Champs
            $table->date('date_rappel');
            $table->string('type')->default('email'); // Ex: 'email', 'sms', 'appel'
            $table->text('contenu');
            $table->string('statut')->default('en attente'); // Ex: 'en attente', 'envoyé', 'échec'

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rappels');
    }
};