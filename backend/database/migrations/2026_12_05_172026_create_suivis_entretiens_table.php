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
        Schema::create('suivis_entretiens', function (Blueprint $table) {
            $table->increments('id_suivi');
            $table->date('date_dernier_entretien')->nullable();
            $table->unsignedInteger('dernier_km')->nullable();
            $table->date('date_echeance')->nullable();
            $table->unsignedInteger('echeance_km')->nullable();
            $table->enum('statut', ['a jour', 'a faire'])->default('a jour');
            $table->unsignedInteger('id_entretien');
            $table->unsignedInteger('id_vehicule');
            $table->foreign('id_vehicule')->references('id_vehicule')->on('vehicules')->onDelete('cascade');
            $table->foreign('id_entretien')->references('id_entretien')->on('regles_entretiens')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suivis_entretiens');
    }
};
