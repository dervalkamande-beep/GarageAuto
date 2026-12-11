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
        Schema::create('horaire_ouverture', function (Blueprint $table) {
            $table->increments('id_horaire');
            $table->unsignedInteger('jour_semaine');
            $table->time('heure_ouverture');
            $table->time('heure_fermeture');
            $table->time('pause_debut')->nullable();
            $table->time('pause_fin')->nullable();
            $table->unsignedInteger('duree_creneau');
            $table->unsignedInteger('capacite_par_creneau');
            $table->date('date_effet');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('horaire_ouverture');
    }
};
