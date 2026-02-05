<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // Dans la nouvelle migration
public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('github_id')->nullable()->unique()->after('email');
        $table->text('github_token')->nullable()->after('github_id');
        $table->text('github_refresh_token')->nullable()->after('github_token');
        // Rendre password nullable pour les utilisateurs GitHub
        $table->string('password')->nullable()->change();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
