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
        Schema::create('versions_devis', function (Blueprint $table) {
            $table->increments('id_version_devis');
            $table->unsignedInteger('numero_version');
            $table->enum('statut_version', ['brouillon', 'envoyer', 'accepter', 'refuser', 'expirer', 'remplacer'])->default('brouillon');
            $table->unsignedInteger('total_ht');
            $table->unsignedInteger('total_tva');
            $table->unsignedInteger('total_ttc');
            $table->decimal('taux_tva', 5 ,2);
            $table->date('date_validite')->nullable();
            $table->dateTime('date_envoi_devis')->nullable();
            $table->dateTime('date_acceptation_devis')->nullable();
            $table->string('pdf_devis')->nullable();
            $table->string('commentaire_client')->nullable();
            $table->unsignedInteger('id_devis');
            $table->unsignedInteger('id_utilisateur');
            $table->foreign('id_devis')->references('id_devis')->on('devis')->onDelete('cascade');
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateurs')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('versions_devis');
    }
};
