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
        Schema::create('documents_vehicules', function (Blueprint $table) {
            $table->increments('id_document');
            $table->enum('type_document', ['assurance', 'visite technique', 'vignette', 'carte grise', 'autre']);
            $table->string('numero_document', 50)->nullable();
            $table->date('date_expiration');
            $table->string('fichier_chemin')->nullable();
            $table->unsignedInteger('id_vehicule');
            $table->foreign('id_vehicule')->references('id_vehicule')->on('vehicules')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents_vehicules');
    }
};
