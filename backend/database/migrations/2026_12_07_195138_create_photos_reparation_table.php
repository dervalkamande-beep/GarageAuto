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
        Schema::create('photos_reparation', function (Blueprint $table) {
            $table->increments('id_photo_reparation');
            $table->enum('type', ['diagnostic', 'avancement', 'controle']);
            $table->string('chemin');
            $table->string('legende', 150)->nullable();
            $table->boolean('visible_client');
            $table->unsignedInteger('id_reparation');
            $table->unsignedInteger('id_utilisateur');
            $table->unsignedInteger('id_version')->nullable();
            $table->foreign('id_reparation')->references('id_reparation')->on('reparations')->onDelete('cascade');
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateurs')->onDelete('restrict');
            $table->foreign('id_version')->references('id_version')->on('versions_diagnostic')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('photos_reparation');
    }
};
