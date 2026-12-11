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
        Schema::create('reparations', function (Blueprint $table) {
            $table->increments('id_reparation');
            $table->string('numero_dossier' , 30)->unique();
            $table->text('description_probleme' )->nullable();
            $table->enum('statut' , ['recu', 'diagnostic', 'attente de validation devis', 'en cours', 'attente de piece', 'control final', 'termine', 'annule', 'remis', 'pret a retirer' ])->default('recu');
            $table->date('date_debut_reelle')->nullable();
            $table->date('date_fin_reelle')->nullable();
            $table->date('date_sortie_prevue')->nullable();
            $table->dateTime('remis_le')->nullable();
            $table->unsignedInteger('kilometrage_sortie')->nullable();
            $table->text('observation_remise')->nullable();
            $table->string('signature_remise')->nullable();
            $table->string('signature_remise_chemin')->nullable();
            $table->string('pdf_remise_chemin')->nullable();
            $table->unsignedInteger('id_fiche')->unique();
            $table->unsignedInteger('id_utilisateur');
            $table->unsignedInteger('remis_par')->nullable();
            $table->foreign('id_fiche')->references('id_fiche')->on('fiches_reception')->onDelete('restrict');
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateurs')->onDelete('restrict');
            $table->foreign('remis_par')->references('id_utilisateur')->on('utilisateurs')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reparations');
    }
};
