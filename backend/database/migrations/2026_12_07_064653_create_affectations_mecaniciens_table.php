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
        Schema::create('affectations_mecaniciens', function (Blueprint $table) {
            $table->increments('id_affectation');
            $table->dateTime('date_debut_affec')->nullable();
            $table->dateTime('date_fin_affec')->nullable();
            $table->string('motif', 200)->nullable();
            $table->unsignedInteger('id_reparation');
            $table->unsignedInteger('id_utilisateur');
            $table->unsignedInteger('affecter_par');
            $table->foreign('id_reparation')->references('id_reparation')->on('reparations')->onDelete('restrict');
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateurs')->onDelete('restrict');
            $table->foreign('affecter_par')->references('id_utilisateur')->on('utilisateurs')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affectations_mecaniciens');
    }
};
