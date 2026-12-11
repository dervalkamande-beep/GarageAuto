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
        Schema::create('regles_entretiens', function (Blueprint $table) {
            $table->increments('id_entretien');
            $table->unsignedInteger('intervalle_km')->nullable();
            $table->unsignedInteger('intervalle_mois')->nullable();
            $table->unsignedInteger('id_vehicule');
            $table->unsignedInteger('id_categorie')->nullable();
            $table->foreign('id_vehicule')->references('id_vehicule')->on('vehicules')->onDelete('restrict');
            $table->foreign('id_categorie')->references('id_categorie')->on('categories_vehicules')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('regles_entretiens');
    }
};
