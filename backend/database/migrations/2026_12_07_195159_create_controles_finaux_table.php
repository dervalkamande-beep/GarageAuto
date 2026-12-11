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
        Schema::create('controles_finaux', function (Blueprint $table) {
            $table->increments('id_control');
            $table->enum('resultat', ['conforme', 'non conforme']);
            $table->string('observations')->nullable();
            $table->dateTime('date_control');
            $table->unsignedInteger('id_reparation');
            $table->unsignedInteger('id_utilisateur');
            $table->foreign('id_reparation')->references('id_reparation')->on('reparations')->onDelete('restrict');
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateurs')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('controles_finaux');
    }
};
