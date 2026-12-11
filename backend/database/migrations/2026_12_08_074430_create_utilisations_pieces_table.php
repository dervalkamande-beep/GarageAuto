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
        Schema::create('utilisations_pieces', function (Blueprint $table) {
            $table->increments('id_utilisation');
            $table->unsignedInteger('quantite_utiliser');
            $table->enum('statut', ['declaree', 'validee', 'annulee'])->default('declaree');
            $table->dateTime('date_validation')->nullable();
            $table->unsignedInteger('id_piece');
            $table->unsignedInteger('id_reparation');
            $table->unsignedInteger('id_utilisateur');
            $table->unsignedInteger('valider_par')->nullable();
            $table->foreign('id_piece')->references('id_piece')->on('pieces')->onDelete('restrict');
            $table->foreign('id_reparation')->references('id_reparation')->on('reparations')->onDelete('restrict');
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateurs')->onDelete('restrict');
            $table->foreign('valider_par')->references('id_utilisateur')->on('utilisateurs')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilisations_pieces');
    }
};
