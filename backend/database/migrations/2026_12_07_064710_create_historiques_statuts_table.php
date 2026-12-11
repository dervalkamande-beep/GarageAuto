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
        Schema::create('historiques_statuts', function (Blueprint $table) {
            $table->increments('id_historique_statut');
            $table->string('ancien_statut', 40)->nullable();
            $table->string('nouveau_statut', 40);
            $table->string('commentaire')->nullable();
            $table->unsignedInteger('id_reparation');
            $table->unsignedInteger('id_utilisateur');
            $table->foreign('id_reparation')->references('id_reparation')->on('reparations')->onDelete('cascade');
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateurs')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historiques_statuts');
    }
};
