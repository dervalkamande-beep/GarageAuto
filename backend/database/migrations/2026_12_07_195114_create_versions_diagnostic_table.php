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
        Schema::create('versions_diagnostic', function (Blueprint $table) {
            $table->increments('id_version');
            $table->unsignedInteger('numero_version');
            $table->text('description_probleme');
            $table->text('cause_probale')->nullable();
            $table->text('pieces_defectueuses')->nullable();
            $table->text('reparation_recommandee')->nullable();
            $table->text('observations')->nullable();
            $table->unsignedInteger('id_diagnotic');
            $table->unsignedInteger('id_utilisateur');
            $table->foreign('id_diagnotic')->references('id_diagnostic')->on('diagnostics')->onDelete('cascade');
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateurs')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('versions_diagnostic');
    }
};
