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
        Schema::create('diagnostics', function (Blueprint $table) {
            $table->increments('id_diagnostic');
            $table->enum('statut_validation', ['brouillon', 'a vallider', 'valider'])->default('brouillon');
            $table->dateTime('date_validation')->nullable();
            $table->unsignedInteger('id_reparation')->unique();
            $table->unsignedInteger('valider_par')->nullable();
            $table->foreign('id_reparation')->references('id_reparation')->on('reparations')->onDelete('restrict');
            $table->foreign('valider_par')->references('id_utilisateur')->on('utilisateurs')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diagnostics');
    }
};
