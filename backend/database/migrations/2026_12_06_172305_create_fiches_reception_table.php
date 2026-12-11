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
        Schema::create('fiches_reception', function (Blueprint $table) {
            $table->increments('id_fiche');
            $table->text('observations')->nullable();
            $table->string('etat_general', 180)->nullable();
            $table->text('dommage_existant')->nullable();
            $table->unsignedInteger('kilometrage');
            $table->string('signature_client_chemin')->nullable();
            $table->string('signature_receptionnaire')->nullable();
            $table->string('pdf_chemin')->nullable();
            $table->dateTime('date_reception');
            $table->unsignedInteger('id_vehicule');
            $table->unsignedInteger('id_utilisateur');
            $table->unsignedInteger('id_rendez_vous')->nullable()->unique();
            $table->foreign('id_vehicule')->references('id_vehicule')->on('vehicules')->onDelete('restrict');
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateurs')->onDelete('restrict');
            $table->foreign('id_rendez_vous')->references('id_rendez_vous')->on('rendez_vous')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fiches_reception');
    }
};
