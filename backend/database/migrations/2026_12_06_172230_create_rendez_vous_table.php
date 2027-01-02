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
        Schema::create('rendez_vous', function (Blueprint $table) {
            $table->increments('id_rendez_vous');
            $table->string('description_probleme', 255)->nullable();
            $table->dateTime('date_souhaitee');
            $table->dateTime('date_confirme')->nullable();
            $table->dateTime('date_proposee')->nullable();
            $table->unsignedInteger('duree_estimee')->nullable();
            $table->string('motif_decision', 200)->nullable();
            $table->dateTime('decide_le')->nullable();
            $table->enum('statut', ['en attente', 'confirme', 'propose', 'refuse', 'annule', 'absent', 'honore'])->default('en attente');
            $table->unsignedInteger('id_vehicule');
            $table->unsignedInteger('id_utilisateur');
            $table->unsignedInteger('id_service')->nullable();
            $table->unsignedInteger('traiter_par')->nullable();
            $table->foreign('id_vehicule')->references('id_vehicule')->on('vehicules')->onDelete('restrict');
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateurs')->onDelete('restrict');
            $table->foreign('id_service')->references('id_service')->on('services')->onDelete('set null');
            $table->foreign('traiter_par')->references('id_utilisateur')->on('utilisateurs')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rendez_vous');
    }
};
