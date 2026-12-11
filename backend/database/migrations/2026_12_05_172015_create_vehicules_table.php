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
        Schema::create('vehicules', function (Blueprint $table) {
            $table->increments('id_vehicule');
            $table->string('marque', 30);
            $table->string('modele', 30);
            $table->string('immatriculation', 50)->unique();
            $table->unsignedInteger('kilometrage');
            $table->enum('carburant', ["essence", "diesel", "hybride", "electrique"])->default("essence");
            $table->unsignedInteger('annee_mise_circulation')->nullable();
            $table->enum('statut', ["archive", "actif"])->default("actif");
            $table->unsignedInteger('id_utilisateur');
            $table->unsignedInteger('id_categorie')->nullable();
            $table->unsignedInteger('enregistrer_par')->nullable();
            $table->foreign("id_utilisateur")->references("id_utilisateur")->on("utilisateurs")->onDelete("restrict");
            $table->foreign("id_categorie")->references("id_categorie")->on("categories_vehicules")->onDelete("set null");
            $table->foreign("enregistrer_par")->references("id_utilisateur")->on("utilisateurs")->onDelete("set null");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicules');
    }
};
