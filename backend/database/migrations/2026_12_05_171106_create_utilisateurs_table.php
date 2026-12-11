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
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->increments('id_utilisateur');
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->string('email')->unique();
            $table->string('telephone', 30)->unique();
            $table->string('adresse')->nullable();
            $table->string('mot_de_passe');
            $table->enum('role', ["client", "mecanicien", "receptionnaire", "gerant"])->default("client");
            $table->enum('statut', ['actif', 'inactif'])->default('actif');
            $table->enum('langue', ["fr", 'en'])->default("fr");
            $table->string('photo_chemin', 100)->nullable();
            $table->json('preference_notification')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};
